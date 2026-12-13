@extends('layouts.admin')

@php($edit = $user->exists)
@section('title', $edit ? 'Ubah Pengguna' : 'Tambah Pengguna')
@section('heading', $edit ? 'Ubah Pengguna' : 'Tambah Pengguna')

@section('content')
<form method="POST" action="{{ $edit ? route('admin.pengguna.update', $user) : route('admin.pengguna.store') }}" class="a-card" style="max-width:720px">
    @csrf
    @if ($edit) @method('PUT') @endif
    <div class="row">
        <div class="col-md-6"><x-form-input name="name" label="Nama" :value="$user->name" :required="true" /></div>
        <div class="col-md-6"><x-form-input name="email" type="email" label="Email" :value="$user->email" :required="true" /></div>
        <div class="col-md-6"><x-form-input name="phone" label="Telepon / WhatsApp" :value="$user->phone" /></div>
        <div class="col-md-6 mb-3">
            <label class="form-label">Role <span class="req">*</span></label>
            <select name="role" class="form-select @error('role') is-invalid @enderror">
                <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin / Owner</option>
                <option value="karyawan" @selected(old('role', $user->role) === 'karyawan')>Karyawan</option>
            </select>
            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6"><x-form-input name="password" type="password" :label="$edit ? 'Password Baru' : 'Password'" :required="! $edit" :hint="$edit ? 'Kosongkan jika tidak diganti.' : 'Minimal 6 karakter.'" autocomplete="new-password" /></div>
        <div class="col-md-6"><x-form-input name="password_confirmation" type="password" label="Konfirmasi Password" autocomplete="new-password" /></div>
    </div>
    @if (! ($edit && $user->id === auth()->id()))
        <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1" @checked(old('is_active', $user->is_active))><label class="form-check-label" for="is_active">Akun aktif</label></div>
    @endif
    <div class="d-flex justify-content-end gap-2"><a href="{{ route('admin.pengguna.index') }}" class="btn btn-light">Batal</a><button class="btn btn-primary">{{ $edit ? 'Simpan Perubahan' : 'Simpan' }}</button></div>
</form>
@endsection
