<?php

namespace App\Helpers;

use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class Gcs
{
    public const KONTAK = [
        'instagram'        => 'https://www.instagram.com/goldencombatsport.official_/',
        'instagram_handle' => '@goldencombatsport.official_',
        'whatsapp'         => 'https://wa.me/6281807851183',
        'whatsapp_number'  => '6281807851183',
        'whatsapp_display' => '+62 818-0785-1183',
        'email'            => 'isaacabdikadeviraldy@gmail.com',
        'email_gmail'      => 'https://mail.google.com/mail/?view=cm&fs=1&to=isaacabdikadeviraldy@gmail.com',
        'alamat'           => 'Jl. Bintaro Raya No.16, RT.2/RW.10, Jakarta Selatan',
        'maps'             => 'https://maps.app.goo.gl/JPZrZ44wvW5Stj3S8',
        'maps_embed'       => 'https://maps.google.com/maps?q=Jl.%20Bintaro%20Raya%20No.16%20Jakarta%20Selatan&t=&z=15&ie=UTF8&iwloc=&output=embed',
    ];

    public const PROVINSI = [
        'Aceh', 'Sumatera Utara', 'Sumatera Barat', 'Riau', 'Jambi', 'Sumatera Selatan',
        'Bengkulu', 'Lampung', 'Kepulauan Bangka Belitung', 'Kepulauan Riau',
        'DKI Jakarta', 'Jawa Barat', 'Jawa Tengah', 'DI Yogyakarta', 'Jawa Timur',
        'Banten', 'Bali', 'Nusa Tenggara Barat', 'Nusa Tenggara Timur',
        'Kalimantan Barat', 'Kalimantan Tengah', 'Kalimantan Selatan', 'Kalimantan Timur', 'Kalimantan Utara',
        'Sulawesi Utara', 'Sulawesi Tengah', 'Sulawesi Selatan', 'Sulawesi Tenggara', 'Gorontalo',
        'Sulawesi Barat', 'Maluku', 'Maluku Utara', 'Papua', 'Papua Barat', 'Papua Selatan',
        'Papua Tengah', 'Papua Pegunungan', 'Papua Barat Daya',
    ];

    public const STATUS_PENDAFTAR = [
        'Menunggu Review', 'Menunggu Pembayaran', 'Perlu Verifikasi', 'Aktif', 'Ditolak',
    ];

    public static function rupiah($angka): string
    {
        return 'Rp' . number_format((int) $angka, 0, ',', '.');
    }

    public static function tanggal($tanggal, string $format = 'j F Y'): string
    {
        if (! $tanggal) {
            return '-';
        }

        return Carbon::parse($tanggal)->locale('id')->translatedFormat($format);
    }

    public static function jam(?string $jam): string
    {
        return $jam ? str_replace(':', '.', $jam) : '-';
    }

    /** Ubah nomor 08xxxx menjadi 628xxxx untuk link wa.me */
    public static function nomorWa(string $nomor): string
    {
        $angka = preg_replace('/\D+/', '', $nomor);
        if (str_starts_with($angka, '0')) {
            $angka = '62' . substr($angka, 1);
        }

        return $angka;
    }

    public static function waLink(?string $nomor = null, ?string $teks = null): string
    {
        $nomor = $nomor ? self::nomorWa($nomor) : self::KONTAK['whatsapp_number'];
        $url = 'https://wa.me/' . $nomor;

        return $teks ? $url . '?text=' . rawurlencode($teks) : $url;
    }

    /** Teks multi-baris (textarea) menjadi array bersih. */
    public static function baris(?string $teks): array
    {
        if (! $teks) {
            return [];
        }

        $baris = preg_split('/\r\n|\r|\n/', $teks) ?: [];

        return array_values(array_filter(array_map('trim', $baris), fn ($b) => $b !== ''));
    }

    public static function fotoUrl(?string $path): ?string
    {
        if (! $path) {
            return null;
        }
        if (filter_var($path, FILTER_VALIDATE_URL)) {
            return $path;
        }

        return asset($path);
    }

    /**
     * Simpan file upload. Jika CLOUDINARY_* di-set (mis. di Vercel) file diunggah ke Cloudinary
     * dan URL absolutnya disimpan; jika tidak, disimpan lokal di public/uploads/{folder}.
     */
    public static function simpanFile(UploadedFile $file, string $folder, string $prefix = 'file'): string
    {
        $cloud  = env('CLOUDINARY_CLOUD_NAME');
        $preset = env('CLOUDINARY_UPLOAD_PRESET');

        if ($cloud && $preset) {
            $resp = \Illuminate\Support\Facades\Http::attach(
                'file', file_get_contents($file->getRealPath()), $file->getClientOriginalName()
            )->post("https://api.cloudinary.com/v1_1/{$cloud}/auto/upload", [
                'upload_preset' => $preset,
                'folder'        => 'gcs/' . $folder,
            ]);

            if (! $resp->successful() || ! $resp->json('secure_url')) {
                throw new \RuntimeException('Upload ke Cloudinary gagal.');
            }

            return $resp->json('secure_url');
        }

        $dir = public_path('uploads/' . $folder);
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $nama = $prefix . '-' . Str::lower(Str::random(10)) . '.' . strtolower($file->getClientOriginalExtension());
        $file->move($dir, $nama);

        return 'uploads/' . $folder . '/' . $nama;
    }

    /** Hapus file lokal di public/uploads (URL Cloudinary & foto bawaan di public/images dilewati). */
    public static function hapusFile(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            $abs = public_path($path);
            if (is_file($abs)) {
                @unlink($abs);
            }
        }
    }

    /** Nama kelas badge Bootstrap untuk sebuah status. */
    public static function warnaStatus(?string $status): string
    {
        return match ($status) {
            'Aktif', 'Terkonfirmasi', 'Lunas'                                   => 'success',
            'Menunggu Pembayaran', 'Menunggu Konfirmasi', 'Perlu Verifikasi'    => 'warning',
            'Ditolak', 'Belum Dibayar'                                          => 'danger',
            'Menunggu Review'                                                   => 'info',
            default                                                             => 'secondary',
        };
    }

    public static function samarkanNama(string $nama): string
    {
        return collect(explode(' ', $nama))
            ->map(fn ($kata) => mb_substr($kata, 0, 2) . str_repeat('•', max(mb_strlen($kata) - 2, 1)))
            ->implode(' ');
    }
}
