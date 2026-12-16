<?php

namespace Database\Seeders;

use App\Models\Guru;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    public function run(): void
    {
        $dataGuru = [
            ['nama_guru' => 'Deni Maulana, S.T', 'mata_pelajaran' => 'Database'],
            ['nama_guru' => 'Imas Maesaroh, S.T', 'mata_pelajaran' => 'Game'],
            ['nama_guru' => 'Bintang Anugrah, S.T', 'mata_pelajaran' => 'Laravel'],
            ['nama_guru' => 'Andi Moh. Farnadi, S.Kom', 'mata_pelajaran' => 'Desain'],
            ['nama_guru' => 'Kurniawati, S.Kom', 'mata_pelajaran' => 'BRD'],
            ['nama_guru' => 'Adi Lesan, S.T', 'mata_pelajaran' => 'Pemrograman Dasar'],
        ];
        foreach ($dataGuru as $guru) Guru::firstOrCreate($guru);
    }
}
