<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Genre ::create([
            'name' => 'Fiksi',
            'description' => 'Genre fiksi mencakup karya-karya yang bersifat imajinatif dan tidak berdasarkan pada kejadian nyata. Contohnya termasuk novel, cerita pendek, dan fiksi ilmiah.'
        ]);

        Genre ::create([
            'name' => 'Non-Fiksi',
            'description' => 'Genre non-fiksi mencakup karya-karya yang didasarkan pada fakta dan informasi nyata. Contohnya termasuk biografi, sejarah, dan buku panduan.'
        ]);

        Genre ::create([
            'name' => 'Misteri',
            'description' => 'Genre misteri mencakup karya-karya yang berfokus pada pemecahan teka-teki atau kejahatan. Contohnya termasuk novel detektif dan cerita kriminal.'
        ]);
    }
}
