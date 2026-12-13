@extends('layouts.admin')

@section('title', 'Program')
@section('heading', 'Program Bela Diri')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted mb-0">Atur foto, deskripsi, dan status program. Program berstatus <strong>Aktif</strong> otomatis bisa dipilih di formulir pendaftaran.</p>
    <a href="{{ route('admin.program.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Program</a>
</div>

<div class="a-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table a-table datatable">
            <thead><tr><th class="no-sort">Foto</th><th>Program</th><th>Asal</th><th>Status</th><th>Pendaftar</th><th>Urutan</th><th class="no-sort text-end">Aksi</th></tr></thead>
            <tbody>
            @foreach ($programs as $p)
                <tr>
                    <td>@if ($p->foto_url)<img src="{{ $p->foto_url }}" class="thumb" alt="{{ $p->nama }}">@else<div class="thumb d-flex align-items-center justify-content-center text-muted"><i class="bi bi-image"></i></div>@endif</td>
                    <td><strong>{{ $p->nama }}</strong><div class="small text-muted">{{ \Illuminate\Support\Str::limit($p->deskripsi_singkat, 60) }}</div></td>
                    <td>{{ $p->asal ?: '—' }}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.program.toggle', $p) }}" class="d-inline">@csrf @method('PATCH')
                            <button class="btn btn-sm {{ $p->isAktif() ? 'btn-success' : 'btn-outline-secondary' }}" title="Klik untuk mengubah status">
                                {{ $p->isAktif() ? 'Aktif' : 'Segera Hadir' }} <i class="bi bi-arrow-repeat"></i>
                            </button>
                        </form>
                    </td>
                    <td>{{ $p->pendaftar_count }}</td>
                    <td>{{ $p->urutan }}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('program.show', $p->slug) }}" target="_blank" class="btn btn-sm btn-outline-dark" title="Lihat di website"><i class="bi bi-eye"></i></a>
                        <a href="{{ route('admin.program.edit', $p) }}" class="btn btn-sm btn-outline-dark"><i class="bi bi-pencil"></i> Ubah</a>
                        <form method="POST" action="{{ route('admin.program.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus program {{ $p->nama }}?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
