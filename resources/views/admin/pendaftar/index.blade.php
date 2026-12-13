@extends('layouts.admin')

@section('title', 'Data Pendaftar')
@section('heading', request('tipe') === 'free_trial' ? 'Free Trial' : 'Data Pendaftar')

@section('content')
<div class="a-card mb-3 filter-bar">
    <form method="GET" action="{{ route('admin.pendaftar.index') }}" class="row g-2 align-items-end">
        <div class="col-lg-3 col-md-6">
            <label class="form-label">Cari</label>
            <input type="text" name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Nama, no. registrasi, WhatsApp…">
        </div>
        <div class="col-lg-2 col-md-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach ($statusList as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ $s }}</option>@endforeach
            </select>
        </div>
        <div class="col-lg-2 col-md-4">
            <label class="form-label">Jenis</label>
            <select name="tipe" class="form-select">
                <option value="">Semua</option>
                <option value="reguler" @selected(request('tipe') === 'reguler')>Reguler</option>
                <option value="free_trial" @selected(request('tipe') === 'free_trial')>Free Trial</option>
            </select>
        </div>
        <div class="col-lg-2 col-md-4">
            <label class="form-label">Paket</label>
            <select name="paket_id" class="form-select">
                <option value="">Semua paket</option>
                @foreach ($paketList as $pk)<option value="{{ $pk->id }}" @selected((int) request('paket_id') === $pk->id)>{{ $pk->nama }}</option>@endforeach
            </select>
        </div>
        <div class="col-lg-2 col-md-4">
            <label class="form-label">Urutkan</label>
            <select name="urut" class="form-select">
                @foreach ($urutList as $k => $v)<option value="{{ $k }}" @selected(request('urut', 'terbaru') === $k)>{{ $v }}</option>@endforeach
            </select>
        </div>
        <div class="col-lg-1 col-12 d-flex gap-1">
            <button class="btn btn-primary flex-grow-1" title="Terapkan"><i class="bi bi-funnel"></i></button>
            <a href="{{ route('admin.pendaftar.index') }}" class="btn btn-outline-secondary" title="Reset"><i class="bi bi-x-lg"></i></a>
        </div>
        <div class="col-12">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="arsip" value="1" id="arsip" @checked(request()->boolean('arsip')) onchange="this.form.submit()">
                <label class="form-check-label small" for="arsip">Tampilkan arsip (data yang dihapus)</label>
            </div>
        </div>
    </form>
</div>

<div class="a-card p-0 overflow-hidden">
    <div class="px-3 pt-3 pb-2 small text-muted">Menampilkan {{ $pendaftar->firstItem() ?? 0 }}–{{ $pendaftar->lastItem() ?? 0 }} dari {{ $pendaftar->total() }} pendaftar</div>
    <div class="table-responsive">
        <table class="table a-table">
            <thead>
                <tr><th>No. Registrasi</th><th>Nama Anak</th><th>Orang Tua / WA</th><th>Program · Paket</th><th>Sesi</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($pendaftar as $p)
                <tr>
                    <td class="mono">{{ $p->no_registrasi }}<div class="text-muted" style="font-size:.68rem;font-family:inherit;font-weight:500">{{ $p->created_at->format('d M Y') }}</div></td>
                    <td><strong>{{ $p->nama_lengkap }}</strong><div class="text-muted small">{{ $p->umur }} th · {{ $p->jenis_kelamin }}</div></td>
                    <td>{{ $p->nama_ortu }}<div class="small"><a href="{{ \App\Helpers\Gcs::waLink($p->whatsapp) }}" target="_blank" class="text-success text-decoration-none"><i class="bi bi-whatsapp"></i> {{ $p->whatsapp }}</a></div></td>
                    <td>{{ $p->program->nama ?? '-' }}<div class="small text-muted">{{ $p->is_trial ? 'Free Trial' : ($p->paket->nama ?? '-') }}</div></td>
                    <td class="small">{{ $p->jadwal ? $p->jadwal->hari . ', ' . $p->jadwal->rentang : '—' }}</td>
                    <td><x-status-badge :status="$p->status" /></td>
                    <td class="text-end text-nowrap">
                        @if ($p->trashed())
                            <form method="POST" action="{{ route('admin.pendaftar.restore', $p->id) }}" class="d-inline">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-success">Pulihkan</button></form>
                        @else
                            <a href="{{ route('admin.pendaftar.show', $p) }}" class="btn btn-sm btn-outline-dark">Detail</a>
                            @if (! $p->is_trial && $p->status !== 'Aktif')
                                <a href="{{ route('admin.pembayaran.create', ['pendaftar_id' => $p->id]) }}" class="btn btn-sm btn-primary">Catat Bayar</a>
                            @endif
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-5">Tidak ada data yang cocok dengan filter.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($pendaftar->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">{{ $pendaftar->links() }}</div>
    @endif
</div>
@endsection
