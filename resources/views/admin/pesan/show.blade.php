@extends('layouts.admin')

@section('title', 'Pesan dari ' . $pesan->nama)
@section('heading', 'Detail Pesan')

@section('content')
<div class="a-card" style="max-width:820px">
    <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
        <div><h2 class="font-display" style="font-size:1.6rem">{{ $pesan->subjek }}</h2><div class="text-muted small">{{ $pesan->created_at->format('d M Y, H.i') }}</div></div>
        <div class="d-flex gap-2 align-items-start"><a href="{{ $waLink }}" target="_blank" class="btn btn-success"><i class="bi bi-whatsapp"></i> Balas via WhatsApp</a><a href="mailto:{{ $pesan->email }}" class="btn btn-outline-dark"><i class="bi bi-envelope"></i> Email</a></div>
    </div>
    <div class="dl-row"><span>Nama</span><span>{{ $pesan->nama }}</span></div>
    <div class="dl-row"><span>Email</span><span>{{ $pesan->email }}</span></div>
    <div class="dl-row"><span>WhatsApp</span><span>{{ $pesan->whatsapp }}</span></div>
    <div class="p-3 mt-3 rounded-3" style="background:#f9fafb;white-space:pre-line">{{ $pesan->pesan }}</div>
    <div class="d-flex justify-content-between mt-3">
        <a href="{{ route('admin.pesan.index') }}" class="btn btn-light">&larr; Kembali</a>
        <form method="POST" action="{{ route('admin.pesan.destroy', $pesan) }}" onsubmit="return confirm('Hapus pesan ini?')">@csrf @method('DELETE')<button class="btn btn-outline-danger"><i class="bi bi-trash"></i> Hapus</button></form>
    </div>
</div>
@endsection
