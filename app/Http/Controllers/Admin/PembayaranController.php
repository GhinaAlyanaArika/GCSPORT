<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\Gcs;
use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\Pembayaran;
use App\Models\Pendaftar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = Pembayaran::with(['pendaftar', 'pengonfirmasi'])
            ->when($request->query('status'), fn ($q, $v) => $q->where('status', $v))
            ->when($request->query('metode'), fn ($q, $v) => $q->where('metode', $v))
            ->when($request->query('cari'), function ($q, $kata) {
                $q->where(function ($w) use ($kata) {
                    $w->where('no_pembayaran', 'like', "%{$kata}%")
                        ->orWhereHas('pendaftar', fn ($p) => $p->where('nama_lengkap', 'like', "%{$kata}%")
                            ->orWhere('no_registrasi', 'like', "%{$kata}%"));
                });
            })
            ->latest();

        return view('admin.pembayaran.index', [
            'pembayaran' => $query->paginate(10)->withQueryString(),
            'total_terkonfirmasi' => (int) Pembayaran::where('status', 'Terkonfirmasi')->sum('jumlah'),
            'total_menunggu'      => (int) Pembayaran::where('status', 'Menunggu Konfirmasi')->sum('jumlah'),
            'jumlah_menunggu'     => Pembayaran::where('status', 'Menunggu Konfirmasi')->count(),
            'jumlah_tunai'        => Pembayaran::where('metode', 'tunai')->where('status', 'Menunggu Konfirmasi')->count(),
        ]);
    }

    /** Form "Catat Pembayaran" (tunai/transfer yang diterima langsung oleh admin). */
    public function create(Request $request)
    {
        $kandidat = Pendaftar::where('tipe', 'reguler')
            ->whereIn('status', ['Menunggu Pembayaran', 'Perlu Verifikasi'])
            ->with('invoice')->orderBy('nama_lengkap')->get();

        $terpilih = $kandidat->firstWhere('id', (int) $request->query('pendaftar_id'));

        return view('admin.pembayaran.create', compact('kandidat', 'terpilih'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'pendaftar_id'  => ['required', Rule::exists('pendaftar', 'id')->where('tipe', 'reguler')],
            'metode'        => ['required', Rule::in(['tunai', 'transfer'])],
            'jumlah'        => ['required', 'integer', 'min:1'],
            'tanggal_bayar' => ['required', 'date'],
            'bukti'         => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'catatan'       => ['nullable', 'string', 'max:1000'],
            'diterima'      => ['accepted'],
        ], [
            'pendaftar_id.required' => 'Pilih pendaftar.',
            'metode.required'       => 'Pilih metode pembayaran.',
            'jumlah.required'       => 'Jumlah diterima wajib diisi.',
            'jumlah.integer'        => 'Jumlah harus berupa angka.',
            'tanggal_bayar.required' => 'Tanggal pembayaran wajib diisi.',
            'bukti.mimes'           => 'Bukti harus JPG, PNG, atau PDF.',
            'diterima.accepted'     => 'Centang pernyataan bahwa pembayaran telah diterima.',
        ]);

        $pendaftar = Pendaftar::findOrFail($data['pendaftar_id']);
        $invoice = $pendaftar->invoice()->latest('id')->first();

        $path = $nama = null;
        if ($request->hasFile('bukti')) {
            $nama = $request->file('bukti')->getClientOriginalName();
            $path = Gcs::simpanFile($request->file('bukti'), 'bukti', 'bukti');
        }

        $pembayaran = Pembayaran::create([
            'no_pembayaran'   => 'PYM-' . date('Y') . '-' . str_pad((string) ((Pembayaran::max('id') ?? 0) + 1), 6, '0', STR_PAD_LEFT),
            'pendaftar_id'    => $pendaftar->id,
            'invoice_id'      => $invoice?->id,
            'jenis'           => 'Registrasi + Iuran Bulan Pertama',
            'metode'          => $data['metode'],
            'jumlah'          => $data['jumlah'],
            'status'          => 'Menunggu Konfirmasi',
            'bukti'           => $path,
            'nama_file_bukti' => $nama,
            'tanggal_bayar'   => $data['tanggal_bayar'],
            'catatan'         => $data['catatan'] ?? null,
        ]);

        $this->terima($pembayaran);

        return redirect()->route('admin.pendaftar.show', $pendaftar)
            ->with('success', 'Pembayaran dicatat. Status pendaftar kini Aktif.');
    }

    public function konfirmasi(Pembayaran $pembayaran)
    {
        $this->terima($pembayaran);

        return back()->with('success', "Pembayaran {$pembayaran->no_pembayaran} dikonfirmasi. Pendaftar menjadi Aktif.");
    }

    public function tolak(Request $request, Pembayaran $pembayaran)
    {
        $data = $request->validate([
            'catatan' => ['required', 'string', 'max:500'],
        ], ['catatan.required' => 'Isi alasan penolakan.']);

        $pembayaran->update([
            'status'            => 'Ditolak',
            'catatan'           => $data['catatan'],
            'dikonfirmasi_oleh' => auth()->id(),
            'dikonfirmasi_at'   => now(),
        ]);

        $pembayaran->pendaftar?->update(['status' => 'Menunggu Pembayaran']);

        LogAktivitas::catat('tolak_pembayaran', "Tolak pembayaran {$pembayaran->no_pembayaran}", $pembayaran->pendaftar_id);

        return back()->with('success', 'Pembayaran ditolak. Pendaftar diminta mengirim ulang.');
    }

    /** Pembayaran diterima → invoice lunas → pendaftar aktif. */
    private function terima(Pembayaran $pembayaran): void
    {
        $pembayaran->update([
            'status'            => 'Terkonfirmasi',
            'dikonfirmasi_oleh' => auth()->id(),
            'dikonfirmasi_at'   => now(),
        ]);

        $pembayaran->invoice?->update(['status' => 'Lunas', 'lunas_at' => now()]);
        $pembayaran->pendaftar?->update(['status' => 'Aktif']);

        LogAktivitas::catat('konfirmasi_pembayaran', "Konfirmasi pembayaran {$pembayaran->no_pembayaran}", $pembayaran->pendaftar_id);
    }
}
