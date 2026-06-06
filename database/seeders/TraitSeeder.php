<?php

namespace Database\Seeders;

use App\Models\AnimalTrait;
use Illuminate\Database\Seeder;

class TraitSeeder extends Seeder
{
    public function run(): void
    {
        $traits = [
            ['name' => 'Energik',        'icon' => 'bolt'],
            ['name' => 'Tenang',         'icon' => 'self_improvement'],
            ['name' => 'Ramah Anak',     'icon' => 'child_care'],
            ['name' => 'Ramah Hewan',    'icon' => 'pets'],
            ['name' => 'Penurut',        'icon' => 'check_circle'],
            ['name' => 'Playful',        'icon' => 'sports_esports'],
            ['name' => 'Penyayang',      'icon' => 'favorite'],
            ['name' => 'Mandiri',        'icon' => 'person'],
            ['name' => 'Terlatih',       'icon' => 'school'],
            ['name' => 'Suka Dalam Rumah', 'icon' => 'home'],
        ];

        foreach ($traits as $trait) {
            AnimalTrait::firstOrCreate(['name' => $trait['name']], $trait);
        }
    }
}
