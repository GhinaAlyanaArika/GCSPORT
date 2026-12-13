@extends('layouts.admin')

@php($edit = $pelatih->exists)
@section('title', $edit ? 'Ubah Profil Pelatih' : 'Tambah Pelatih')
@section('heading', $edit ? 'Ubah Profil ' . $pelatih->nama : 'Tambah Pelatih')

@section('content')
<form method="POST" action="{{ $edit ? route('admin.pelatih.update', $pelatih) : route('admin.pelatih.store') }}" enctype="multipart/form-data">
    @csrf
    @if ($edit) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="a-card">
                <div class="row">
                    <div class="col-md-6"><x-form-input name="nama" label="Nama Lengkap" :value="$pelatih->nama" :required="true" /></div>
                    <div class="col-md-6"><x-form-input name="julukan" label="Sapaan / Julukan" :value="$pelatih->julukan" placeholder="Coach Isaac" /></div>
                    <div class="col-md-6"><x-form-input name="jabatan" label="Peran / Jabatan" :value="$pelatih->jabatan" placeholder="Pelatih dan Owner Golden Combat Sport" /></div>
                    <div class="col-md-6"><x-form-input name="perguruan" label="Perguruan" :value="$pelatih->perguruan" placeholder="Pencak Silat Merpati Putih" /></div>
                    <div class="col-12"><x-form-input name="slug" label="Slug (URL)" :value="$pelatih->slug" hint="Kosongkan agar otomatis dari nama." /></div>
                </div>
                <div class="mb-3"><label class="form-label">Ringkasan (kartu di beranda)</label><textarea name="ringkasan" rows="2" class="form-control @error('ringkasan') is-invalid @enderror">{{ old('ringkasan', $pelatih->ringkasan) }}</textarea>@error('ringkasan')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label class="form-label">Profil Lengkap</label><textarea name="profil" rows="7" class="form-control @error('profil') is-invalid @enderror">{{ old('profil', $pelatih->profil) }}</textarea><div class="form-text">Satu baris baru = satu paragraf.</div>@error('profil')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="mb-3"><label class="form-label">Perjalanan (timeline)</label><textarea name="perjalanan" rows="4" class="form-control" placeholder="2019|Mulai melatih sebagai asisten pelatih">{{ old('perjalanan', $pelatih->perjalanan) }}</textarea><div class="form-text">Satu baris per tahap, format: <code>Label|Keterangan</code>.</div></div>
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="form-label">Pencapaian</label><textarea name="pencapaian" rows="4" class="form-control">{{ old('pencapaian', $pelatih->pencapaian) }}</textarea><div class="form-text">Satu pencapaian per baris.</div></div>
                    <div class="col-md-6 mb-3"><label class="form-label">Sekolah Binaan</label><textarea name="sekolah_binaan" rows="4" class="form-control">{{ old('sekolah_binaan', $pelatih->sekolah_binaan) }}</textarea><div class="form-text">Satu sekolah per baris.</div></div>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="a-card mb-3">
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1" @checked(old('is_active', $pelatih->is_active))><label class="form-check-label" for="is_active">Tampilkan di website</label></div>
                <x-form-input name="urutan" type="number" label="Urutan" :value="$pelatih->urutan" min="1" />
            </div>
            @foreach (['foto' => 'Foto Utama (potret)', 'foto_2' => 'Foto Kedua (opsional)'] as $kolom => $label)
                <div class="a-card mb-3">
                    <label class="form-label">{{ $label }}</label>
                    @php($url = $pelatih->{$kolom . '_url'})
                    @if ($url)<img src="{{ $url }}" class="preview-img mb-2 d-block" alt="{{ $label }}">@endif
                    <input type="file" name="{{ $kolom }}" accept="image/*" class="form-control @error($kolom) is-invalid @enderror">
                    @error($kolom)<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text">JPG/PNG/WEBP, maks. 5 MB. Kosongkan jika tidak diganti.</div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="d-flex justify-content-end gap-2 mt-3"><a href="{{ route('admin.pelatih.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary">{{ $edit ? 'Simpan Perubahan' : 'Simpan' }}</button></div>
</form>
@endsection
