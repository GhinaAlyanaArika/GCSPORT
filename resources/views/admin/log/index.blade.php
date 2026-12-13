@extends('layouts.admin')

@section('title', 'Riwayat Aktivitas')
@section('heading', 'Riwayat Aktivitas')

@section('content')
<div class="a-card p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table a-table">
            <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Deskripsi</th></tr></thead>
            <tbody>
            @forelse ($logs as $l)
                <tr>
                    <td class="text-nowrap small">{{ $l->created_at->format('d M Y, H.i') }}</td>
                    <td>{{ $l->user->name ?? 'Orang tua / sistem' }}</td>
                    <td><span class="badge text-bg-light border">{{ $l->aksi }}</span></td>
                    <td>{{ $l->deskripsi }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-5">Belum ada aktivitas.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($logs->hasPages())<div class="p-3 border-top d-flex justify-content-end">{{ $logs->links() }}</div>@endif
</div>
@endsection
