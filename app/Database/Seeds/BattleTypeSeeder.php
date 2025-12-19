<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BattleTypeSeeder extends Seeder
{
  public function run(): void
  {
    $battleTypes = [
      // ========== PVE : Combat contre l'IA par rareté ==========
      [
        'id' => 1,
        'name' => 'PVE Commun',
        'id_booster' => 1, // Booster Commun
        'quantity' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 2,
        'name' => 'PVE Peu Commun',
        'id_booster' => 2, // Booster Peu Commun
        'quantity' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 3,
        'name' => 'PVE Rare',
        'id_booster' => 3, // Booster Rare
        'quantity' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 4,
        'name' => 'PVE Épique',
        'id_booster' => 4, // Booster Épique
        'quantity' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],

      // ========== PVP : Combat contre un autre joueur ==========
      [
        'id' => 5,
        'name' => 'PVP',
        'id_booster' => 1, // Booster Commun
        'quantity' => 2,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ]
    ];

    $builder = $this->db->table('battle_type');

    foreach ($battleTypes as $battleType) {
      $builder->insert($battleType);
    }
  }
}
