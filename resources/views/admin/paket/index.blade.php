@extends('layouts.admin')

@section('title', 'Paket & Harga')
@section('heading', 'Paket & Harga')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted mb-0">Data master harga. Perubahan harga otomatis tampil di website tanpa mengubah kode.</p>
    <a href="{{ route('admin.paket.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Paket</a>
</div>
<div class="a-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table a-table datatable">
            <thead><tr><th>Kode</th><th>Nama</th><th>Tipe</th><th>Frekuensi</th><th>Harga</th><th>Status</th><th class="no-sort text-end">Aksi</th></tr></thead>
            <tbody>
            @foreach ($paketList as $p)
                <tr>
                    <td class="mono">{{ $p->kode }}</td>
                    <td><strong>{{ $p->nama }}</strong>@if ($p->is_unggulan) <span class="badge text-bg-warning">Diminati</span>@endif<div class="small text-muted">{{ $p->deskripsi }}</div></td>
                    <td>{{ ucfirst($p->tipe) }}</td>
                    <td>{{ $p->frekuensi ?: '—' }}</td>
                    <td data-order="{{ $p->harga }}"><strong>{{ \App\Helpers\Gcs::rupiah($p->harga) }}</strong></td>
                    <td>@if ($p->is_active)<span class="badge-status success">Aktif</span>@else<span class="badge-status secondary">Nonaktif</span>@endif</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.paket.edit', $p) }}" class="btn btn-sm btn-outline-dark"><i class="bi bi-pencil"></i> Ubah</a>
                        <form method="POST" action="{{ route('admin.paket.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus paket {{ $p->nama }}?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
