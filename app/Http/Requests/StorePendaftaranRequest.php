<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'whatsapp'  => preg_replace('/\D+/', '', (string) $this->input('whatsapp')),
            'instagram' => ltrim(trim((string) $this->input('instagram')), '@') ?: null,
        ]);
    }

    public function rules(): array
    {
        return [
            'tipe'              => ['required', Rule::in(['reguler', 'free_trial'])],
            'nama_lengkap'      => ['required', 'string', 'max:120'],
            'jenis_kelamin'     => ['required', Rule::in(['Laki-laki', 'Perempuan'])],
            'tempat_lahir'      => ['required', 'string', 'max:100'],
            'tanggal_lahir'     => ['required', 'date', 'before:today', 'after:' . now()->subYears(25)->format('Y-m-d')],
            'jalan'             => ['required', 'string', 'max:200'],
            'nomor_rumah'       => ['required', 'string', 'max:30'],
            'rt'                => ['required', 'string', 'max:5'],
            'rw'                => ['required', 'string', 'max:5'],
            'kelurahan'         => ['required', 'string', 'max:100'],
            'kecamatan'         => ['required', 'string', 'max:100'],
            'kota'              => ['required', 'string', 'max:100'],
            'provinsi'          => ['required', 'string', 'max:100'],
            'kode_pos'          => ['required', 'digits:5'],
            'riwayat_kesehatan' => ['nullable', 'string', 'max:1000'],
            'nama_ortu'         => ['required', 'string', 'max:120'],
            'whatsapp'          => ['required', 'regex:/^[0-9]{10,15}$/'],
            'instagram'         => ['nullable', 'string', 'max:60'],
            'program_id'        => ['required', Rule::exists('program', 'id')->where('status', 'aktif')],
            'paket'             => ['required_if:tipe,reguler', 'nullable', Rule::exists('paket', 'kode')->where('tipe', 'bulanan')->where('is_active', true)],
            'jadwal_id'         => ['nullable', Rule::exists('jadwal', 'id')->where('is_active', true)],
            'setuju'            => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'      => ':attribute wajib diisi.',
            'required_if'   => ':attribute wajib dipilih.',
            'max'           => ':attribute maksimal :max karakter.',
            'digits'        => ':attribute harus :digits digit angka.',
            'date'          => ':attribute tidak valid.',
            'before'        => ':attribute harus sebelum hari ini.',
            'after'         => ':attribute tidak valid.',
            'in'            => ':attribute tidak valid.',
            'exists'        => ':attribute yang dipilih tidak tersedia.',
            'accepted'      => 'Anda harus menyetujui pernyataan pendaftaran.',
            'whatsapp.regex' => 'Nomor WhatsApp hanya angka, 10–15 digit (contoh: 081807851183).',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama_lengkap'      => 'Nama lengkap',
            'jenis_kelamin'     => 'Jenis kelamin',
            'tempat_lahir'      => 'Tempat lahir',
            'tanggal_lahir'     => 'Tanggal lahir',
            'jalan'             => 'Nama jalan',
            'nomor_rumah'       => 'Nomor rumah',
            'rt'                => 'RT',
            'rw'                => 'RW',
            'kelurahan'         => 'Kelurahan/Desa',
            'kecamatan'         => 'Kecamatan',
            'kota'              => 'Kabupaten/Kota',
            'provinsi'          => 'Provinsi',
            'kode_pos'          => 'Kode pos',
            'riwayat_kesehatan' => 'Riwayat kesehatan',
            'nama_ortu'         => 'Nama orang tua/wali',
            'whatsapp'          => 'Nomor WhatsApp',
            'instagram'         => 'Instagram',
            'program_id'        => 'Program',
            'paket'             => 'Paket latihan',
            'jadwal_id'         => 'Jadwal',
        ];
    }
}
