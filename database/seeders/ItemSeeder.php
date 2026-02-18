<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Disable foreign key checks to allow truncation
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        \Illuminate\Support\Facades\DB::table('user_items')->truncate();
        \App\Models\Item::truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        $items = [
            [
                'name' => 'Marco Neón',
                'description' => 'Un borde brillante y colorido para tu avatar.',
                'price' => 500,
                'type' => 'avatar_frame',
                'data' => ['class' => 'ring-4 ring-pink-500 shadow-[0_0_15px_rgba(236,72,153,0.7)]'],
                'is_active' => true,
            ],
            [
                'name' => 'Marco Dorado',
                'description' => 'Elegancia pura para los V.I.P.',
                'price' => 1000,
                'type' => 'avatar_frame',
                'data' => ['class' => 'ring-4 ring-yellow-400 shadow-[0_0_15px_rgba(250,204,21,0.7)]'],
                'is_active' => true,
            ],
            [
                'name' => 'Marco Fuego',
                'description' => 'Ardiente y peligroso.',
                'price' => 800,
                'type' => 'avatar_frame',
                'data' => ['class' => 'ring-4 ring-orange-500 shadow-[0_0_15px_rgba(249,115,22,0.7)]'],
                'is_active' => true,
            ],
            [
                'name' => 'Fondo Cyber',
                'description' => 'Un fondo estilo cyberpunk para tu perfil.',
                'price' => 750,
                'type' => 'profile_bg',
                'data' => ['class' => 'bg-gradient-to-r from-purple-900 via-indigo-900 to-blue-900'],
                'is_active' => true,
            ],
            [
                'name' => 'Fondo Galaxia',
                'description' => 'El universo en tu perfil.',
                'price' => 1200,
                'type' => 'profile_bg',
                'data' => ['class' => 'bg-gradient-to-tr from-slate-900 via-purple-900 to-slate-900'],
                'is_active' => true,
            ],
             [
                'name' => 'Fondo Sunset',
                'description' => 'Un atardecer relajante.',
                'price' => 900,
                'type' => 'profile_bg',
                'data' => ['class' => 'bg-gradient-to-br from-orange-500 to-purple-600'],
                'is_active' => true,
            ],
            [
                'name' => 'Nombre Fuego',
                'description' => 'Haz que tu nombre arda en llamas.',
                'price' => 300,
                'type' => 'username_color',
                'data' => ['class' => 'text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-red-600'],
                'is_active' => true,
            ],
            [
                'name' => 'Nombre Hacker',
                'description' => 'Estilo terminal retro.',
                'price' => 450,
                'type' => 'username_color',
                'data' => ['class' => 'text-green-400 font-mono tracking-widest'],
                'is_active' => true,
            ],
            [
                'name' => 'Corona VIP',
                'description' => 'Solo para la realeza del club.',
                'price' => 5000,
                'type' => 'badge',
                'data' => ['icon' => '👑'],
                'is_active' => true,
            ],
        ];

        foreach ($items as $item) {
            \App\Models\Item::create($item);
        }
    }
}
