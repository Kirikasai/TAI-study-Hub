<?php

namespace Database\Seeders;

use App\Models\Block;
use Illuminate\Database\Seeder;

class BlockSeeder extends Seeder
{
    public function run(): void
    {
        Block::create([
            'name' => 'Bloque I - Organización del Estado y Administración Pública',
            'description' => 'Constitución Española, organización del Estado y estructura de las Administraciones Públicas.',
        ]);

        Block::create([
            'name' => 'Bloque II - Derecho Administrativo',
            'description' => 'Principios y normativa básica del Derecho Administrativo.',
        ]);

        Block::create([
            'name' => 'Bloque III - Administración Electrónica',
            'description' => 'Administración electrónica, servicios digitales y normativa relacionada.',
        ]);

        Block::create([
            'name' => 'Bloque IV - Tecnología e Informática',
            'description' => 'Sistemas informáticos, redes, bases de datos, desarrollo y tecnologías de la información.',
        ]);
    }
}
