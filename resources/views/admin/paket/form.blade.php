@extends('layouts.admin')

@php($edit = $paket->exists)
@section('title', $edit ? 'Ubah Paket' : 'Tambah Paket')
@section('heading', $edit ? 'Ubah Paket ' . $paket->nama : 'Tambah Paket')

@section('content')
<form method="POST" action="{{ $edit ? route('admin.paket.update', $paket) : route('admin.paket.store') }}" class="a-card" style="max-width:760px">
    @csrf
    @if ($edit) @method('PUT') @endif
    <div class="row">
        <div class="col-md-6"><x-form-input name="kode" label="Kode" :value="$paket->kode" :required="true" placeholder="PAKET3" hint="Unik, tanpa spasi (huruf/angka/strip)." /></div>
        <div class="col-md-6"><x-form-input name="nama" label="Nama Paket" :value="$paket->nama" :required="true" placeholder="Paket 3" /></div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Tipe <span class="req">*</span></label>
            <select name="tipe" class="form-select @error('tipe') is-invalid @enderror">
                <option value="bulanan" @selected(old('tipe', $paket->tipe) === 'bulanan')>Bulanan (paket latihan)</option>
                <option value="registrasi" @selected(old('tipe', $paket->tipe) === 'registrasi')>Registrasi (biaya awal)</option>
            </select>
            @error('tipe')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><x-form-input name="harga" type="number" label="Harga (Rp)" :value="$paket->harga" :required="true" min="0" /></div>
        <div class="col-md-6"><x-form-input name="frekuensi" label="Frekuensi" :value="$paket->frekuensi" placeholder="2x / minggu" /></div>
        <div class="col-md-6"><x-form-input name="urutan" type="number" label="Urutan" :value="$paket->urutan" min="0" /></div>
        <div class="col-12"><x-form-input name="deskripsi" label="Deskripsi singkat" :value="$paket->deskripsi" placeholder="2 kali latihan per minggu" /></div>
    </div>
    <div class="d-flex gap-4 mb-3">
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1" @checked(old('is_active', $paket->is_active))><label class="form-check-label" for="is_active">Aktif</label></div>
        <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="is_unggulan" id="is_unggulan" value="1" @checked(old('is_unggulan', $paket->is_unggulan))><label class="form-check-label" for="is_unggulan">Tandai "Paling Diminati"</label></div>
    </div>
    <div class="d-flex justify-content-end gap-2"><a href="{{ route('admin.paket.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary">{{ $edit ? 'Simpan Perubahan' : 'Simpan' }}</button></div>
</form>
@endsection
