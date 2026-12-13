@extends('layouts.admin')

@section('title', 'Jadwal Latihan')
@section('heading', 'Jadwal Latihan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted mb-0">Jadwal ini tampil di kalender website, footer, dan pilihan sesi pada formulir pendaftaran.</p>
    <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Jadwal</a>
</div>
<div class="a-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table a-table datatable">
            <thead><tr><th>Hari</th><th>Jam</th><th>Nama Sesi</th><th>Kelompok Usia</th><th>Lokasi</th><th>Status</th><th class="no-sort text-end">Aksi</th></tr></thead>
            <tbody>
            @foreach ($jadwalList as $j)
                <tr>
                    <td><strong>{{ $j->hari }}</strong></td>
                    <td>{{ $j->rentang }}</td>
                    <td>{{ $j->label }}</td>
                    <td>{{ $j->kelompok_usia ?: '—' }}</td>
                    <td class="small">{{ $j->lokasi ?: '—' }}</td>
                    <td>@if ($j->is_active)<span class="badge-status success">Aktif</span>@else<span class="badge-status secondary">Nonaktif</span>@endif</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.jadwal.edit', $j) }}" class="btn btn-sm btn-outline-dark"><i class="bi bi-pencil"></i> Ubah</a>
                        <form method="POST" action="{{ route('admin.jadwal.destroy', $j) }}" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
