<?php

namespace Database\Seeders;

use App\Models\About;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@pplg.local'], [
            'name' => 'Administrator', 'password' => Hash::make('AdminPPLG123!'), 'is_admin' => true,
        ]);
        $this->call(GuruSeeder::class);
        About::updateOrCreate(['id' => 1], [
            'nama_pembuat' => 'Dini Anggraeni', 'kelas' => 'XI PPLG 3',
            'nama_aplikasi' => 'Website Informasi Jurusan PPLG',
            'deskripsi' => 'Website ini dikembangkan sebagai media informasi jurusan Pengembangan Perangkat Lunak dan Gim (PPLG). Pengunjung dapat mengenal jurusan serta melihat daftar guru dan mata pelajaran. Data dan informasi profil dikelola oleh administrator.',
        ]);
    }
}
