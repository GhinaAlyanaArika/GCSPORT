@extends('layouts.admin')

@section('title', 'Detail ' . $pendaftar->no_registrasi)
@section('heading', 'Detail Pendaftaran')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <nav class="small text-muted mb-1"><a href="{{ route('admin.pendaftar.index') }}" class="text-muted">Data Pendaftar</a> / <span class="mono">{{ $pendaftar->no_registrasi }}</span></nav>
        <h2 class="font-display mb-0" style="font-size:1.9rem">{{ $pendaftar->nama_lengkap }} <x-status-badge :status="$pendaftar->status" /></h2>
        <div class="small text-muted">{{ $pendaftar->is_trial ? 'Free Trial' : 'Siswa Reguler' }} · Dibuat {{ \App\Helpers\Gcs::tanggal($pendaftar->created_at, 'j F Y, H.i') }}</div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.pendaftar.index') }}" class="btn btn-outline-dark">Kembali</a>
        <a href="{{ $waLink }}" target="_blank" class="btn btn-success"><i class="bi bi-whatsapp"></i> Hubungi via WhatsApp</a>
        @if (! $pendaftar->is_trial && $pendaftar->status !== 'Aktif')
            <a href="{{ route('admin.pembayaran.create', ['pendaftar_id' => $pendaftar->id]) }}" class="btn btn-primary">Catat Pembayaran</a>
        @endif
    </div>
</div>

@if ($pendaftar->trashed())
    <x-alert type="warning">Data ini berada di arsip.
        <form method="POST" action="{{ route('admin.pendaftar.restore', $pendaftar->id) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-dark ms-2">Pulihkan</button></form>
    </x-alert>
@endif

<div class="row g-3">
    <div class="col-xl-8">
        <div class="a-card mb-3">
            <div class="a-title">Data Anak</div><div class="a-sub">Identitas atlet</div>
            <div class="row">
                <div class="col-md-6">
                    <div class="dl-row"><span>Nama lengkap</span><span>{{ $pendaftar->nama_lengkap }}</span></div>
                    <div class="dl-row"><span>Jenis kelamin</span><span>{{ $pendaftar->jenis_kelamin }}</span></div>
                    <div class="dl-row"><span>Tempat, tgl lahir</span><span>{{ $pendaftar->tempat_lahir }}, {{ \App\Helpers\Gcs::tanggal($pendaftar->tanggal_lahir) }}</span></div>
                    <div class="dl-row"><span>Umur</span><span>{{ $pendaftar->umur }} tahun</span></div>
                </div>
                <div class="col-md-6">
                    <div class="dl-row"><span>Alamat</span><span>{{ $pendaftar->alamat_lengkap }}</span></div>
                    <div class="dl-row"><span>Riwayat kesehatan</span><span>{{ $pendaftar->riwayat_kesehatan ?: 'Tidak ada' }}</span></div>
                </div>
            </div>
        </div>

        <div class="a-card mb-3">
            <div class="a-title">Orang Tua / Wali</div><div class="a-sub">Kontak penanggung jawab</div>
            <div class="row">
                <div class="col-md-6"><div class="dl-row"><span>Nama</span><span>{{ $pendaftar->nama_ortu }}</span></div><div class="dl-row"><span>WhatsApp</span><span><a href="{{ $waLink }}" target="_blank" class="text-success">{{ $pendaftar->whatsapp }}</a></span></div></div>
                <div class="col-md-6"><div class="dl-row"><span>Instagram</span><span>{{ $pendaftar->instagram ? '@' . $pendaftar->instagram : '—' }}</span></div></div>
            </div>
        </div>

        <div class="a-card mb-3">
            <div class="a-title">Program &amp; Jadwal</div><div class="a-sub">Pilihan saat mendaftar</div>
            <div class="row">
                <div class="col-md-6"><div class="dl-row"><span>Program</span><span>{{ $pendaftar->program->nama ?? '-' }}</span></div><div class="dl-row"><span>Paket</span><span>{{ $pendaftar->paket ? $pendaftar->paket->nama . ' — ' . \App\Helpers\Gcs::rupiah($pendaftar->paket->harga) . '/bln' : 'Free Trial' }}</span></div></div>
                <div class="col-md-6"><div class="dl-row"><span>Sesi diminta</span><span>{{ $pendaftar->jadwal ? $pendaftar->jadwal->hari . ', ' . $pendaftar->jadwal->rentang : 'Ditentukan admin' }}</span></div>
                    @if ($pendaftar->invoice->isNotEmpty())<div class="dl-row"><span>Total tagihan</span><span>{{ \App\Helpers\Gcs::rupiah($pendaftar->invoice->sortByDesc('id')->first()->total) }}</span></div>@endif</div>
            </div>
        </div>

        @if (! $pendaftar->is_trial)
        <div class="a-card">
            <div class="a-title">Riwayat Pembayaran</div><div class="a-sub">{{ $pendaftar->pembayaran->count() }} transaksi tercatat</div>
            <div class="table-responsive">
                <table class="table a-table">
                    <thead><tr><th>No.</th><th>Metode</th><th>Jumlah</th><th>Status</th><th>Bukti</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                    @forelse ($pendaftar->pembayaran as $b)
                        <tr>
                            <td class="mono">{{ $b->no_pembayaran }}<div class="text-muted small" style="font-family:inherit;font-weight:500">{{ \App\Helpers\Gcs::tanggal($b->tanggal_bayar, 'd M Y') }}</div></td>
                            <td>{{ ucfirst($b->metode) }}</td>
                            <td>{{ \App\Helpers\Gcs::rupiah($b->jumlah) }}</td>
                            <td><x-status-badge :status="$b->status" /></td>
                            <td>@if ($b->bukti_url)<a href="{{ $b->bukti_url }}" target="_blank">Lihat</a>@else — @endif</td>
                            <td class="text-end text-nowrap">
                                @if ($b->status === 'Menunggu Konfirmasi')
                                    <form method="POST" action="{{ route('admin.pembayaran.konfirmasi', $b) }}" class="d-inline" onsubmit="return confirm('Terima pembayaran ini?')">@csrf @method('PATCH')<button class="btn btn-sm btn-primary">Terima</button></form>
                                    <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#tolak{{ $b->id }}">Tolak</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pembayaran.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @endif
    </div>

    <div class="col-xl-4">
        <div class="a-card mb-3">
            <div class="a-title">Status &amp; Catatan Admin</div><div class="a-sub">Ubah status dan tulis catatan internal</div>
            <form method="POST" action="{{ route('admin.pendaftar.update', $pendaftar) }}">
                @csrf @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                        @foreach ($statusList as $s)<option value="{{ $s }}" @selected(old('status', $pendaftar->status) === $s)>{{ $s }}</option>@endforeach
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Catatan Admin</label>
                    <textarea name="catatan_admin" rows="4" class="form-control @error('catatan_admin') is-invalid @enderror" placeholder="Catatan internal…">{{ old('catatan_admin', $pendaftar->catatan_admin) }}</textarea>
                    @error('catatan_admin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-primary w-100">Simpan Perubahan</button>
            </form>
            @unless ($pendaftar->trashed())
                <form method="POST" action="{{ route('admin.pendaftar.destroy', $pendaftar) }}" class="mt-2" onsubmit="return confirm('Pindahkan pendaftar ini ke arsip?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger w-100"><i class="bi bi-archive"></i> Arsipkan</button>
                </form>
            @endunless
        </div>

        <div class="a-card">
            <div class="a-title">Riwayat Aktivitas</div><div class="a-sub">Jejak perubahan data ini</div>
            @forelse ($pendaftar->logAktivitas->sortByDesc('id')->take(10) as $log)
                <div class="log-item"><span class="dot"></span><div><div>{{ $log->deskripsi }}</div><div class="text-muted" style="font-size:.7rem">{{ $log->created_at->format('d M Y, H.i') }} · {{ $log->user->name ?? 'Orang tua' }}</div></div></div>
            @empty
                <p class="text-muted small mb-0">Belum ada aktivitas.</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Modal tolak pembayaran --}}
@foreach ($pendaftar->pembayaran->where('status', 'Menunggu Konfirmasi') as $b)
<div class="modal fade" id="tolak{{ $b->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><form method="POST" action="{{ route('admin.pembayaran.tolak', $b) }}" class="modal-content">
        @csrf @method('PATCH')
        <div class="modal-header"><h5 class="modal-title">Tolak {{ $b->no_pembayaran }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><label class="form-label">Alasan penolakan <span class="req">*</span></label><textarea name="catatan" rows="3" class="form-control" required placeholder="Contoh: bukti transfer tidak terbaca"></textarea></div>
        <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-danger">Tolak Pembayaran</button></div>
    </form></div>
</div>
@endforeach
@endsection
