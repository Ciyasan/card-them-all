<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MonsterTypeSeeder extends Seeder
{
  public function run(): void
  {
    $types = [
      [
        'id' => 1,
        'name' => 'Feu',
        'color' => '#FF4500'
      ],
      [
        'id' => 2,
        'name' => 'Plante',
        'color' => '#228B22'
      ],
      [
        'id' => 3,
        'name' => 'Eau',
        'color' => '#1E90FF'
      ],
      [
        'id' => 4,
        'name' => 'Normal',
        'color' => '#A8A878'
      ],
      [
        'id' => 5,
        'name' => 'Lumière',
        'color' => '#FFFACD'
      ],
      [
        'id' => 6,
        'name' => 'Ténèbres',
        'color' => '#191970'
      ],
      [
        'id' => 7,
        'name' => 'Électrique',
        'color' => '#FFD700'
      ],
      [
        'id' => 8,
        'name' => 'Air',
        'color' => '#87CEEB'
      ],
      [
        'id' => 9,
        'name' => 'Terre',
        'color' => '#8B4513'
      ]
    ];

    $builder = $this->db->table('monster_type');

    foreach ($types as $type) {
      $builder->insert($type);
    }
  }
}
