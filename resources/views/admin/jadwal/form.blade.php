@extends('layouts.admin')

@php($edit = $jadwal->exists)
@section('title', $edit ? 'Ubah Jadwal' : 'Tambah Jadwal')
@section('heading', $edit ? 'Ubah Jadwal' : 'Tambah Jadwal')

@section('content')
<form method="POST" action="{{ $edit ? route('admin.jadwal.update', $jadwal) : route('admin.jadwal.store') }}" class="a-card" style="max-width:760px">
    @csrf
    @if ($edit) @method('PUT') @endif
    <div class="row">
        <div class="col-md-4 mb-3">
            <label class="form-label">Hari <span class="req">*</span></label>
            <select name="hari" class="form-select @error('hari') is-invalid @enderror" required>
                @foreach ($hariList as $h)<option value="{{ $h }}" @selected(old('hari', $jadwal->hari) === $h)>{{ $h }}</option>@endforeach
            </select>
            @error('hari')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4"><x-form-input name="jam_mulai" type="time" label="Jam Mulai" :value="$jadwal->jam_mulai" :required="true" /></div>
        <div class="col-md-4"><x-form-input name="jam_selesai" type="time" label="Jam Selesai" :value="$jadwal->jam_selesai" :required="true" /></div>
        <div class="col-12"><x-form-input name="label" label="Nama Sesi" :value="$jadwal->label" :required="true" placeholder="Latihan Silat Pagi" /></div>
        <div class="col-md-6"><x-form-input name="kelompok_usia" label="Kelompok Usia" :value="$jadwal->kelompok_usia" placeholder="Anak 6–15 tahun" /></div>
        <div class="col-md-6"><x-form-input name="urutan" type="number" label="Urutan" :value="$jadwal->urutan" min="1" /></div>
        <div class="col-12"><x-form-input name="lokasi" label="Lokasi" :value="$jadwal->lokasi" /></div>
    </div>
    <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1" @checked(old('is_active', $jadwal->is_active))><label class="form-check-label" for="is_active">Aktif (tampil di website)</label></div>
    <div class="d-flex justify-content-end gap-2"><a href="{{ route('admin.jadwal.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary">{{ $edit ? 'Simpan Perubahan' : 'Simpan' }}</button></div>
</form>
@endsection
