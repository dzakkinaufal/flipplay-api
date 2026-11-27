<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
        ['title' => 'Interstellar',    'type' => 'film',   'genre' => 'Sci-Fi'],
        ['title' => 'Breaking Bad',    'type' => 'series', 'genre' => 'Drama'],
        ['title' => 'Laskar Pelangi',  'type' => 'film',   'genre' => 'Drama'],
        ['title' => 'Bohemian Rhapsody','type' => 'musik', 'genre' => 'Rock'],
    ];

    foreach ($data as $item) {
        \App\Models\Media::create($item);
    }
    }
}
