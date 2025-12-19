<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class BoosterSeeder extends Seeder
{
  public function run(): void
  {
    // ========== BOOSTERS DE RARETÉ ==========
    $boosters = [
      // Boosters par rareté
      [
        'id' => 1,
        'name' => 'Booster Commun',
        'monster_quantity' => 5,
        'base_booster_cost' => 1,
        'description' => 'Contient 5 monstres communs stade 0.',
        'id_generation' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 2,
        'name' => 'Booster Peu Commun',
        'monster_quantity' => 5,
        'base_booster_cost' => 5,
        'description' => 'Contient 5 monstres peu communs stade 0. Coûte 5 boosters communs.',
        'id_generation' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 3,
        'name' => 'Booster Rare',
        'monster_quantity' => 3,
        'base_booster_cost' => 15,
        'description' => 'Contient 3 monstres rares stade 0. Coûte 15 boosters communs.',
        'id_generation' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 4,
        'name' => 'Booster Épique',
        'monster_quantity' => 3,
        'base_booster_cost' => 25,
        'description' => 'Contient 3 monstres épiques stade 0. Coûte 25 boosters communs.',
        'id_generation' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 5,
        'name' => 'Booster Légendaire',
        'monster_quantity' => 1,
        'base_booster_cost' => 50,
        'description' => 'Contient 1 monstre légendaire stade 0. Coûte 50 boosters communs.',
        'id_generation' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 6,
        'name' => 'Booster Mythique',
        'monster_quantity' => 1,
        'base_booster_cost' => 100,
        'description' => 'Contient 1 monstre mythique stade 0. Coûte 100 boosters communs.',
        'id_generation' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      
      // ========== BOOSTERS PAR TYPE ==========
      [
        'id' => 7,
        'name' => 'Booster Feu',
        'monster_quantity' => 5,
        'base_booster_cost' => 10,
        'description' => 'Contient 5 monstres de type Feu stade 0 de rareté Commun à Épique. Coûte 10 boosters communs.',
        'id_generation' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 8,
        'name' => 'Booster Plante',
        'monster_quantity' => 5,
        'base_booster_cost' => 10,
        'description' => 'Contient 5 monstres de type Plante stade 0 de rareté Commun à Épique. Coûte 10 boosters communs.',
        'id_generation' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 9,
        'name' => 'Booster Eau',
        'monster_quantity' => 5,
        'base_booster_cost' => 10,
        'description' => 'Contient 5 monstres de type Eau stade 0 de rareté Commun à Épique. Coûte 10 boosters communs.',
        'id_generation' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 10,
        'name' => 'Booster Normal',
        'monster_quantity' => 5,
        'base_booster_cost' => 10,
        'description' => 'Contient 5 monstres de type Normal stade 0 de rareté Commun à Épique. Coûte 10 boosters communs.',
        'id_generation' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 11,
        'name' => 'Booster Lumière',
        'monster_quantity' => 5,
        'base_booster_cost' => 10,
        'description' => 'Contient 5 monstres de type Lumière stade 0 de rareté Commun à Épique. Coûte 10 boosters communs.',
        'id_generation' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 12,
        'name' => 'Booster Ténèbres',
        'monster_quantity' => 5,
        'base_booster_cost' => 10,
        'description' => 'Contient 5 monstres de type Ténèbres stade 0 de rareté Commun à Épique. Coûte 10 boosters communs.',
        'id_generation' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 13,
        'name' => 'Booster Électrique',
        'monster_quantity' => 5,
        'base_booster_cost' => 10,
        'description' => 'Contient 5 monstres de type Électrique stade 0 de rareté Commun à Épique. Coûte 10 boosters communs.',
        'id_generation' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 14,
        'name' => 'Booster Air',
        'monster_quantity' => 5,
        'base_booster_cost' => 10,
        'description' => 'Contient 5 monstres de type Air stade 0 de rareté Commun à Épique. Coûte 10 boosters communs.',
        'id_generation' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id' => 15,
        'name' => 'Booster Terre',
        'monster_quantity' => 5,
        'base_booster_cost' => 10,
        'description' => 'Contient 5 monstres de type Terre stade 0 de rareté Commun à Épique. Coûte 10 boosters communs.',
        'id_generation' => 1,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ]
    ];

    $builderBooster = $this->db->table('booster');
    foreach ($boosters as $booster) {
      $builderBooster->insert($booster);
    }

    // ========== BOOSTER_CONTENT : Association avec les monstres ==========
    $builderContent = $this->db->table('booster_content');
    $builderMonster = $this->db->table('monster');

    // Boosters de rareté (1-6)
    for ($rarity = 1; $rarity <= 6; $rarity++) {
      $monsters = $builderMonster
        ->where('id_rarity', $rarity)
        ->where('evolution_stage', 0)
        ->get()
        ->getResultArray();

      foreach ($monsters as $monster) {
        $builderContent->insert([
          'id_booster' => $rarity,
          'id_monster' => $monster['id']
        ]);
      }
    }

    // Boosters par type (7-15) : types 1-9, raretés 1-4 (Commun à Épique)
    for ($type = 1; $type <= 9; $type++) {
      $boosterId = 6 + $type; // Booster IDs 7-15
      
      $monsters = $builderMonster
        ->where('id_type', $type)
        ->whereIn('id_rarity', [1, 2, 3, 4]) // Commun à Épique
        ->where('evolution_stage', 0)
        ->get()
        ->getResultArray();

      foreach ($monsters as $monster) {
        $builderContent->insert([
          'id_booster' => $boosterId,
          'id_monster' => $monster['id']
        ]);
      }
    }
  }
}
