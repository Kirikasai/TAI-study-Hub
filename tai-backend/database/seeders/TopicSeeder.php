<?php

namespace Database\Seeders;

use App\Models\Block;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class TopicSeeder extends Seeder
{
    public function run(): void
    {
        $block1 = Block::where(
            'name',
            'Bloque I - Organización del Estado y Administración Pública'
        )->first();

        $block2 = Block::where(
            'name',
            'Bloque II - Derecho Administrativo'
        )->first();

        $block3 = Block::where(
            'name',
            'Bloque III - Administración Electrónica'
        )->first();

        $block4 = Block::where(
            'name',
            'Bloque IV - Tecnología e Informática'
        )->first();

        Topic::create([
            'block_id' => $block1->id,
            'number' => 1,
            'title' => 'Constitución Española',
            'content' => 'Contenido del tema pendiente de completar.',
            'summary' => 'Resumen del tema pendiente de completar.',
        ]);

        Topic::create([
            'block_id' => $block1->id,
            'number' => 2,
            'title' => 'Organización del Estado',
            'content' => 'Contenido del tema pendiente de completar.',
            'summary' => 'Resumen del tema pendiente de completar.',
        ]);

        Topic::create([
            'block_id' => $block2->id,
            'number' => 3,
            'title' => 'Derecho Administrativo',
            'content' => 'Contenido del tema pendiente de completar.',
            'summary' => 'Resumen del tema pendiente de completar.',
        ]);

        Topic::create([
            'block_id' => $block3->id,
            'number' => 4,
            'title' => 'Administración Electrónica',
            'content' => 'Contenido del tema pendiente de completar.',
            'summary' => 'Resumen del tema pendiente de completar.',
        ]);

        Topic::create([
            'block_id' => $block4->id,
            'number' => 5,
            'title' => 'Sistemas Informáticos',
            'content' => 'Contenido del tema pendiente de completar.',
            'summary' => 'Resumen del tema pendiente de completar.',
        ]);
    }
}
