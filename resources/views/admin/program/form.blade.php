@extends('layouts.admin')

@php($edit = $program->exists)
@section('title', $edit ? 'Ubah Program' : 'Tambah Program')
@section('heading', $edit ? 'Ubah Program ' . $program->nama : 'Tambah Program')

@section('content')
<form method="POST" action="{{ $edit ? route('admin.program.update', $program) : route('admin.program.store') }}" enctype="multipart/form-data">
    @csrf
    @if ($edit) @method('PUT') @endif
    <div class="row g-3">
        <div class="col-lg-8">
            <div class="a-card">
                <div class="row">
                    <div class="col-md-6"><x-form-input name="nama" label="Nama Program" :value="$program->nama" :required="true" placeholder="Contoh: Silat" /></div>
                    <div class="col-md-6"><x-form-input name="slug" label="Slug (URL)" :value="$program->slug" placeholder="otomatis dari nama" hint="Huruf kecil, angka, strip. Kosongkan agar otomatis." /></div>
                    <div class="col-md-6"><x-form-input name="asal" label="Asal Seni Bela Diri" :value="$program->asal" placeholder="Indonesia" /></div>
                    <div class="col-md-6"><x-form-input name="usia" label="Rentang Usia" :value="$program->usia" placeholder="6–15 tahun" /></div>
                </div>
                <x-form-input name="deskripsi_singkat" label="Deskripsi Singkat (di kotak kecil)" :value="$program->deskripsi_singkat" placeholder="Pencak Silat untuk anak usia 6–15 tahun" />
                <div class="mb-3">
                    <label class="form-label">Deskripsi Lengkap</label>
                    <textarea name="deskripsi" rows="6" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $program->deskripsi) }}</textarea>
                    <div class="form-text">Setiap baris baru menjadi satu paragraf.</div>
                    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-0">
                    <label class="form-label">Manfaat Latihan</label>
                    <textarea name="manfaat" rows="4" class="form-control @error('manfaat') is-invalid @enderror">{{ old('manfaat', $program->manfaat) }}</textarea>
                    <div class="form-text">Satu manfaat per baris.</div>
                    @error('manfaat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="a-card mb-3">
                <div class="mb-3">
                    <label class="form-label">Status <span class="req">*</span></label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="aktif" @selected(old('status', $program->status) === 'aktif')>Aktif (bisa didaftar)</option>
                        <option value="segera_hadir" @selected(old('status', $program->status) === 'segera_hadir')>Segera Hadir</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <x-form-input name="urutan" type="number" label="Urutan Tampil" :value="$program->urutan" min="1" />
            </div>
            <div class="a-card">
                <label class="form-label">Foto Program</label>
                @if ($program->foto_url)
                    <img src="{{ $program->foto_url }}" class="preview-img mb-2 d-block" alt="Foto saat ini" id="previewFoto">
                    <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="hapus_foto" id="hapus_foto" value="1"><label class="form-check-label small" for="hapus_foto">Hapus foto saat ini</label></div>
                @else
                    <img src="" class="preview-img mb-2 d-none" alt="Pratinjau" id="previewFoto">
                @endif
                <input type="file" name="foto" accept="image/*" class="form-control @error('foto') is-invalid @enderror" onchange="var f=this.files[0];if(f){var i=document.getElementById('previewFoto');i.src=URL.createObjectURL(f);i.classList.remove('d-none');}">
                @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">JPG/PNG/WEBP, maksimal 5 MB. Rasio landscape/persegi disarankan.</div>
            </div>
        </div>
    </div>
    <div class="d-flex justify-content-end gap-2 mt-3"><a href="{{ route('admin.program.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary">{{ $edit ? 'Simpan Perubahan' : 'Simpan Program' }}</button></div>
</form>
@endsection
