<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Password otomatis di-hash oleh cast 'hashed' pada model User.
        User::updateOrCreate(
            ['email' => 'admin@gcs.test'],
            [
                'name'      => 'Isaac Abdika Deviraldy',
                'password'  => 'admin123',
                'role'      => 'admin',
                'phone'     => '6281807851183',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'karyawan@gcs.test'],
            [
                'name'      => 'Karyawan GCS',
                'password'  => 'karyawan123',
                'role'      => 'karyawan',
                'is_active' => true,
            ]
        );
    }
}
