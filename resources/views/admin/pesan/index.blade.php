@extends('layouts.admin')

@section('title', 'Pesan Kontak')
@section('heading', 'Pesan Kontak')

@section('content')
<div class="a-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table a-table datatable">
            <thead><tr><th>Tanggal</th><th>Pengirim</th><th>Subjek</th><th>Status</th><th class="no-sort text-end">Aksi</th></tr></thead>
            <tbody>
            @foreach ($pesanList as $p)
                <tr class="{{ $p->sudah_dibaca ? '' : 'fw-semibold' }}">
                    <td data-order="{{ $p->created_at->timestamp }}">{{ $p->created_at->format('d M Y, H.i') }}</td>
                    <td>{{ $p->nama }}<div class="small text-muted">{{ $p->email }}</div></td>
                    <td>{{ \Illuminate\Support\Str::limit($p->subjek, 60) }}</td>
                    <td>@if ($p->sudah_dibaca)<span class="badge-status secondary">Dibaca</span>@else<span class="badge-status warning">Baru</span>@endif</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.pesan.show', $p) }}" class="btn btn-sm btn-outline-dark">Buka</a>
                        <form method="POST" action="{{ route('admin.pesan.destroy', $p) }}" class="d-inline" onsubmit="return confirm('Hapus pesan ini?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
