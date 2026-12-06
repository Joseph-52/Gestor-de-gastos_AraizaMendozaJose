<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
             'Urgente', 'Capricho', 'Hormiga',
             'Fijo','Subscipcion', 'Rembolsable',
             'Universidad','Trabajo', 'Ocio'
        ];

        foreach ($tags as $nombre) {
            Tag::firstOrCreate(['nombre' => $nombre]);
        }
    }
}