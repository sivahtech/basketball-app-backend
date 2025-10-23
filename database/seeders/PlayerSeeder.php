<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Player;

class PlayerSeeder extends Seeder
{
    public function run(): void
    {
        $positions = ['PG', 'SG', 'SF', 'PF', 'C'];

        for ($i = 1; $i <= 100; $i++) {
            Player::create([
                'name' => 'Player ' . $i,
                'position' => $positions[array_rand($positions)],
            ]);
        }
    }
}