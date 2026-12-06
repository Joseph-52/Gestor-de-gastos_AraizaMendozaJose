<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Alimentación', 'descripcion' => 'Comidas, despensa y café'],
            ['nombre' => 'Transporte', 'descripcion' => 'Gasolina, camión, Uber o estacionamiento'],
            ['nombre' => 'Servicios', 'descripcion' => 'Luz, agua, internet y teléfono'],
            ['nombre' => 'Salud', 'descripcion' => 'Farmacia, consultas y bienestar'],
            ['nombre' => 'Entretenimiento', 'descripcion' => 'Salidas, streaming y ocio'],
            ['nombre' => 'Hogar', 'descripcion' => 'Artículos de casa y mantenimiento'],
        ];

        foreach ($categorias as $categoria) {
            Categoria::firstOrCreate(
                ['nombre' => $categoria['nombre']],
                ['descripcion' => $categoria['descripcion']]
            );
        }
    }
}