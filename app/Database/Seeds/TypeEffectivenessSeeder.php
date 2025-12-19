<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TypeEffectivenessSeeder extends Seeder
{
  public function run(): void
  {
    $effectiveness = [
      // Feu (1) > Plante (2)
      [
        'id_attacking_type' => 1,
        'id_defending_type' => 2,
        'multiplier' => 1.5
      ],
      // Feu (1) < Eau (3)
      [
        'id_attacking_type' => 1,
        'id_defending_type' => 3,
        'multiplier' => 0.5
      ],

      // Plante (2) > Eau (3)
      [
        'id_attacking_type' => 2,
        'id_defending_type' => 3,
        'multiplier' => 1.5
      ],
      // Plante (2) < Feu (1)
      [
        'id_attacking_type' => 2,
        'id_defending_type' => 1,
        'multiplier' => 0.5
      ],

      // Eau (3) > Feu (1)
      [
        'id_attacking_type' => 3,
        'id_defending_type' => 1,
        'multiplier' => 1.5
      ],
      // Eau (3) < Plante (2)
      [
        'id_attacking_type' => 3,
        'id_defending_type' => 2,
        'multiplier' => 0.5
      ],
      // Eau (3) > Terre (9)
      [
        'id_attacking_type' => 3,
        'id_defending_type' => 9,
        'multiplier' => 1.5
      ],

      // Normal (4) est neutre envers tous les types (pas d'entrée nécessaire, multiplicateur par défaut = 1.0)

      // Lumière (5) > Ténèbres (6)
      [
        'id_attacking_type' => 5,
        'id_defending_type' => 6,
        'multiplier' => 1.5
      ],
      // Lumière (5) < Ténèbres (6)
      [
        'id_attacking_type' => 5,
        'id_defending_type' => 6,
        'multiplier' => 0.5
      ],

      // Ténèbres (6) > Lumière (5)
      [
        'id_attacking_type' => 6,
        'id_defending_type' => 5,
        'multiplier' => 1.5
      ],
      // Ténèbres (6) < Lumière (5)
      [
        'id_attacking_type' => 6,
        'id_defending_type' => 5,
        'multiplier' => 0.5
      ],

      // Électrique (7) > Eau (3)
      [
        'id_attacking_type' => 7,
        'id_defending_type' => 3,
        'multiplier' => 1.5
      ],
      // Électrique (7) > Air (8)
      [
        'id_attacking_type' => 7,
        'id_defending_type' => 8,
        'multiplier' => 1.5
      ],
      // Électrique (7) < Terre (9)
      [
        'id_attacking_type' => 7,
        'id_defending_type' => 9,
        'multiplier' => 0.5
      ],

      // Air (8) > Terre (9)
      [
        'id_attacking_type' => 8,
        'id_defending_type' => 9,
        'multiplier' => 1.5
      ],
      // Air (8) < Électrique (7)
      [
        'id_attacking_type' => 8,
        'id_defending_type' => 7,
        'multiplier' => 0.5
      ],

      // Terre (9) > Électrique (7)
      [
        'id_attacking_type' => 9,
        'id_defending_type' => 7,
        'multiplier' => 1.5
      ],
      // Terre (9) < Air (8)
      [
        'id_attacking_type' => 9,
        'id_defending_type' => 8,
        'multiplier' => 0.5
      ],
      // Terre (9) < Eau (3)
      [
        'id_attacking_type' => 9,
        'id_defending_type' => 3,
        'multiplier' => 0.5
      ]
    ];

    $builder = $this->db->table('type_effectiveness');

    foreach ($effectiveness as $effect) {
      $builder->insert($effect);
    }
  }
}
