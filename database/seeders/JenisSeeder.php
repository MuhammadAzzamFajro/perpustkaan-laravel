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
        Jenis::create([
            'nama' => 'Fiksi',
            'slug' => 'fiksi',
        ]);

        Jenis::create([
            'nama' => 'Non-Fiksi',
            'slug' => 'non-fiksi',
        ]);

        Jenis::create([
            'nama' => 'Pendidikan',
            'slug' => 'pendidikan',
        ]);

        Jenis::create([
            'nama' => 'Sejarah',
            'slug' => 'sejarah',
        ]);
    }
}
