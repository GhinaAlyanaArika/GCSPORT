@extends('layouts.admin')

@section('title', 'Rekening & Pembayaran')
@section('heading', 'Rekening & Pembayaran')

@section('content')
<form method="POST" action="{{ route('admin.pengaturan.pembayaran.update') }}" class="a-card" style="max-width:760px">
    @csrf
    @method('PUT')
    <div class="a-title">Metode Pembayaran</div><div class="a-sub">Informasi ini ditampilkan kepada orang tua di halaman pembayaran.</div>

    <div class="d-flex gap-4 mb-3">
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="transfer_aktif" id="transfer_aktif" value="1" @checked(old('transfer_aktif', $pengaturan->transfer_aktif))><label class="form-check-label" for="transfer_aktif">Transfer bank aktif</label></div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="tunai_aktif" id="tunai_aktif" value="1" @checked(old('tunai_aktif', $pengaturan->tunai_aktif))><label class="form-check-label" for="tunai_aktif">Tunai aktif</label></div>
    </div>

    <div class="row">
        <div class="col-md-4"><x-form-input name="nama_bank" label="Nama Bank" :value="$pengaturan->nama_bank" placeholder="BCA" /></div>
        <div class="col-md-8"><x-form-input name="no_rekening" label="Nomor Rekening" :value="$pengaturan->no_rekening" placeholder="1234567890" /></div>
        <div class="col-12"><x-form-input name="atas_nama" label="Atas Nama" :value="$pengaturan->atas_nama" /></div>
        <div class="col-12"><x-form-input name="lokasi_tunai" label="Lokasi Pembayaran Tunai" :value="$pengaturan->lokasi_tunai" /></div>
        <div class="col-12 mb-3"><label class="form-label">Instruksi Pembayaran Tunai</label><textarea name="instruksi_tunai" rows="3" class="form-control">{{ old('instruksi_tunai', $pengaturan->instruksi_tunai) }}</textarea></div>
        <div class="col-12"><x-form-input name="whatsapp_admin" label="WhatsApp Admin (angka)" :value="$pengaturan->whatsapp_admin" placeholder="6281807851183" /></div>
    </div>
    <div class="alert alert-light border small">QRIS &amp; Virtual Account belum diaktifkan (sesuai kesepakatan mitra: pembayaran hanya tunai dan transfer).</div>
    <div class="d-flex justify-content-end"><button class="btn btn-primary">Simpan Pengaturan</button></div>
</form>
@endsection
