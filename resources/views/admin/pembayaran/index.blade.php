@extends('layouts.admin')

@section('title', 'Pembayaran')
@section('heading', 'Pembayaran')

@section('content')
<div class="row g-3 mb-3">
    <div class="col-6 col-xl-3"><div class="stat-card ok"><div class="lbl">Total Terkonfirmasi</div><div class="num" style="font-size:1.9rem">{{ \App\Helpers\Gcs::rupiah($total_terkonfirmasi) }}</div><div class="note">Seluruh waktu</div></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card warn"><div class="lbl">Menunggu Konfirmasi</div><div class="num" style="font-size:1.9rem">{{ \App\Helpers\Gcs::rupiah($total_menunggu) }}</div><div class="note">{{ $jumlah_menunggu }} transaksi perlu tindakan</div></div></div>
    <div class="col-6 col-xl-3"><div class="stat-card info"><div class="lbl">Tunai Menunggu</div><div class="num">{{ $jumlah_tunai }}</div><div class="note">Menunggu konfirmasi tunai</div></div></div>
    <div class="col-6 col-xl-3 d-flex"><a href="{{ route('admin.pembayaran.create') }}" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2" style="font-size:1rem"><i class="bi bi-plus-circle"></i> Catat Pembayaran</a></div>
</div>

<div class="a-card mb-3 filter-bar">
    <form method="GET" action="{{ route('admin.pembayaran.index') }}" class="row g-2 align-items-end">
        <div class="col-md-4"><label class="form-label">Cari</label><input type="text" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="No. pembayaran / nama / no. registrasi"></div>
        <div class="col-md-3"><label class="form-label">Status</label>
            <select name="status" class="form-select"><option value="">Semua status</option>@foreach (['Menunggu Konfirmasi', 'Terkonfirmasi', 'Ditolak'] as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>@endforeach</select></div>
        <div class="col-md-3"><label class="form-label">Metode</label>
            <select name="metode" class="form-select"><option value="">Semua metode</option><option value="tunai" @selected(request('metode') === 'tunai')>Tunai</option><option value="transfer" @selected(request('metode') === 'transfer')>Transfer</option></select></div>
        <div class="col-md-2 d-flex gap-1"><button class="btn btn-primary flex-grow-1">Terapkan</button><a href="{{ route('admin.pembayaran.index') }}" class="btn btn-outline-secondary">Reset</a></div>
    </form>
</div>

<div class="a-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table a-table">
            <thead><tr><th>No. Pembayaran</th><th>Nama Anak</th><th>Jenis</th><th>Metode</th><th>Jumlah</th><th>Status</th><th>Bukti</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($pembayaran as $b)
                <tr>
                    <td class="mono">{{ $b->no_pembayaran }}<div class="text-muted small" style="font-family:inherit;font-weight:500">{{ \App\Helpers\Gcs::tanggal($b->tanggal_bayar, 'd M Y') }}</div></td>
                    <td><strong>{{ $b->pendaftar->nama_lengkap ?? '-' }}</strong><div class="small mono text-muted">{{ $b->pendaftar->no_registrasi ?? '' }}</div></td>
                    <td class="small">{{ $b->jenis }}</td>
                    <td>{{ ucfirst($b->metode) }}</td>
                    <td><strong>{{ \App\Helpers\Gcs::rupiah($b->jumlah) }}</strong></td>
                    <td><x-status-badge :status="$b->status" />@if ($b->status === 'Ditolak' && $b->catatan)<div class="small text-muted mt-1">{{ $b->catatan }}</div>@endif</td>
                    <td>@if ($b->bukti_url)<a href="{{ $b->bukti_url }}" target="_blank"><i class="bi bi-paperclip"></i> Lihat</a>@else <span class="text-muted">—</span>@endif</td>
                    <td class="text-end text-nowrap">
                        @if ($b->status === 'Menunggu Konfirmasi')
                            <form method="POST" action="{{ route('admin.pembayaran.konfirmasi', $b) }}" class="d-inline" onsubmit="return confirm('Terima pembayaran {{ $b->no_pembayaran }}?')">@csrf @method('PATCH')<button class="btn btn-sm btn-primary">Terima</button></form>
                            <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" data-bs-target="#tolak{{ $b->id }}">Tolak</button>
                        @endif
                        @if ($b->pendaftar && ! $b->pendaftar->trashed())<a href="{{ route('admin.pendaftar.show', $b->pendaftar_id) }}" class="btn btn-sm btn-outline-dark">Detail</a>@endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-muted py-5">Belum ada pembayaran.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($pembayaran->hasPages())<div class="p-3 border-top d-flex justify-content-end">{{ $pembayaran->links() }}</div>@endif
</div>

@foreach ($pembayaran->where('status', 'Menunggu Konfirmasi') as $b)
<div class="modal fade" id="tolak{{ $b->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog"><form method="POST" action="{{ route('admin.pembayaran.tolak', $b) }}" class="modal-content">
        @csrf @method('PATCH')
        <div class="modal-header"><h5 class="modal-title">Tolak {{ $b->no_pembayaran }}</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
        <div class="modal-body"><label class="form-label">Alasan penolakan <span class="req">*</span></label><textarea name="catatan" rows="3" class="form-control" required></textarea></div>
        <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button><button class="btn btn-danger">Tolak Pembayaran</button></div>
    </form></div>
</div>
@endforeach
@endsection
