<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = [
            'Urgente',
            'Mensual',
            'Hormiga',
            'Trabajo',
            'Compartido',
        ];

        foreach ($tags as $nombre) {
            Tag::firstOrCreate(['nombre' => $nombre]);
        }
    }
}