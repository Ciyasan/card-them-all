<?php

namespace Tests\Support\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RarityTestSeeder extends Seeder
{
    public function run(): void
    {
        $rarities = [
            [
                'id'               => 1,
                'name'             => 'Commun',
                'drop_rate'        => 0.5,
                'color_background' => '#FFFFFF',
            ],
            [
                'id'               => 2,
                'name'             => 'Peu commun',
                'drop_rate'        => 0.1,
                'color_background' => '#00FF00',
            ],
            [
                'id'               => 3,
                'name'             => 'Rare',
                'drop_rate'        => 0.05,
                'color_background' => '#0080FF',
            ],
            [
                'id'               => 4,
                'name'             => 'Épique',
                'drop_rate'        => 0.01,
                'color_background' => '#A020F0',
            ],
            [
                'id'               => 5,
                'name'             => 'Légendaire',
                'drop_rate'        => 0.005,
                'color_background' => '#FF8C00',
            ],
            [
                'id'               => 6,
                'name'             => 'Mythique',
                'drop_rate'        => 0.001,
                'color_background' => '#FFFACD',
            ],
            [
                'id'               => 7,
                'name'             => 'Événement',
                'drop_rate'        => 0.1,
                'color_background' => '#FF1493',
            ],
        ];

        $builder = $this->db->table('rarity');

        foreach ($rarities as $rarity) {
            $builder->insert($rarity);
        }
    }
}
