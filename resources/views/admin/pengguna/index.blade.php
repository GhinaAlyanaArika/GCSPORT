@extends('layouts.admin')

@section('title', 'Pengguna')
@section('heading', 'Manajemen Pengguna')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <p class="text-muted mb-0">Dua role: <strong>Admin / Owner</strong> (akses penuh) dan <strong>Karyawan</strong> (pendaftaran, pembayaran, dan konten).</p>
    <a href="{{ route('admin.pengguna.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Pengguna</a>
</div>
<div class="a-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table a-table datatable">
            <thead><tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th class="no-sort text-end">Aksi</th></tr></thead>
            <tbody>
            @foreach ($users as $u)
                <tr>
                    <td><strong>{{ $u->name }}</strong>@if ($u->id === auth()->id()) <span class="badge text-bg-light border">Anda</span>@endif</td>
                    <td>{{ $u->email }}</td>
                    <td><span class="badge {{ $u->isAdmin() ? 'text-bg-dark' : 'text-bg-secondary' }}">{{ $u->nama_role }}</span></td>
                    <td>@if ($u->is_active)<span class="badge-status success">Aktif</span>@else<span class="badge-status danger">Nonaktif</span>@endif</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.pengguna.edit', $u) }}" class="btn btn-sm btn-outline-dark"><i class="bi bi-pencil"></i> Ubah</a>
                        @if ($u->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.pengguna.destroy', $u) }}" class="d-inline" onsubmit="return confirm('Hapus pengguna {{ $u->name }}?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
