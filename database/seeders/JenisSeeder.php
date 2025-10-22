<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Jenis;

class JenisSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenis = [
            ['nama' => 'Fiksi', 'slug' => 'fiksi'],
            ['nama' => 'Novel', 'slug' => 'novel'],
            ['nama' => 'Pendidikan', 'slug' => 'pendidikan'],
            ['nama' => 'Sejarah', 'slug' => 'sejarah'],
            ['nama' => 'Biografi', 'slug' => 'biografi'],
            ['nama' => 'Sains', 'slug' => 'sains'],
            ['nama' => 'Teknologi', 'slug' => 'teknologi'],
            ['nama' => 'Agama', 'slug' => 'agama'],
            

        ];

        foreach ($jenis as $j) {
            Jenis::firstOrCreate($j);
        }
    }
}
