@extends('layouts.admin')

@section('title', 'Profil Pelatih')
@section('heading', 'Profil Pelatih')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted mb-0">Profil lengkap pelatih yang tampil di halaman About Us dan halaman profil pelatih.</p>
    <a href="{{ route('admin.pelatih.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Pelatih</a>
</div>
<div class="a-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table a-table datatable">
            <thead><tr><th class="no-sort">Foto</th><th>Nama</th><th>Jabatan</th><th>Perguruan</th><th>Tampil</th><th class="no-sort text-end">Aksi</th></tr></thead>
            <tbody>
            @foreach ($pelatihList as $p)
                <tr>
                    <td>@if ($p->foto_url)<img src="{{ $p->foto_url }}" class="thumb" alt="{{ $p->nama }}">@endif</td>
                    <td><strong>{{ $p->nama }}</strong><div class="small text-muted">{{ $p->julukan }}</div></td>
                    <td>{{ $p->jabatan }}</td>
                    <td>{{ $p->perguruan ?: '—' }}</td>
                    <td>@if ($p->is_active)<span class="badge-status success">Ya</span>@else<span class="badge-status secondary">Tidak</span>@endif</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('pelatih.show', $p->slug) }}" target="_blank" class="btn btn-sm btn-outline-dark" title="Lihat di website"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.pelatih.edit', $p) }}" class="btn btn-sm btn-outline-dark"><i class="bi bi-pencil"></i> Ubah</a>
                        <form method="POST" action="{{ route('admin.pelatih.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus profil {{ $p->nama }}?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
