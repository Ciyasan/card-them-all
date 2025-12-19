<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserCollectionSeeder extends Seeder
{
  public function run(): void
  {
    $db = \Config\Database::connect();

    // Récupérer tous les monstres et boosters
    $monsters = $db->query("SELECT id FROM monster")->getResultArray();
    $boosters = $db->query("SELECT id FROM booster")->getResultArray();

    $monsterIds = array_column($monsters, 'id');
    $boosterIds = array_column($boosters, 'id');

    // ========== ADMIN (id: 1) ==========
    // Récupérer l'ID de l'admin
    $adminId = $db->query("SELECT id FROM users WHERE email = 'admin@cardthemall.local'")->getRow()->id;

    // Tous les monstres en 20 exemplaires
    $adminMonsters = [];
    foreach ($monsterIds as $monsterId) {
      $adminMonsters[] = [
        'id_user' => $adminId,
        'id_monster' => $monsterId,
        'quantity' => 20,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ];
    }

    if (!empty($adminMonsters)) {
      $db->table('monster_collection')->insertBatch($adminMonsters);
    }

    // Tous les boosters en 1000 exemplaires
    $adminBoosters = [];
    foreach ($boosterIds as $boosterId) {
      $adminBoosters[] = [
        'id_user' => $adminId,
        'id_booster' => $boosterId,
        'quantity' => 1000,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ];
    }

    if (!empty($adminBoosters)) {
      $db->table('booster_collection')->insertBatch($adminBoosters);
    }

    // ========== UTILISATEUR INTERMÉDIAIRE (id: 2) ==========
    // Récupérer l'ID de l'utilisateur intermédiaire
    $intermediateUserId = $db->query("SELECT id FROM users WHERE email = 'intermediaire@cardthemall.local'")->getRow()->id;

    // 100 monstres répartis aléatoirement
    $intermediateMonsters = [];
    for ($i = 0; $i < 100; $i++) {
      $randomMonsterId = $monsterIds[array_rand($monsterIds)];

      // Vérifier si ce monstre est déjà dans la collection
      $existingKey = array_search($randomMonsterId, array_column($intermediateMonsters, 'id_monster'));

      if ($existingKey !== false) {
        // Incrémenter la quantité
        $intermediateMonsters[$existingKey]['quantity']++;
      } else {
        // Ajouter un nouveau monstre
        $intermediateMonsters[] = [
          'id_user' => $intermediateUserId,
          'id_monster' => $randomMonsterId,
          'quantity' => 1,
          'created_at' => date('Y-m-d H:i:s'),
          'updated_at' => date('Y-m-d H:i:s')
        ];
      }
    }

    if (!empty($intermediateMonsters)) {
      $db->table('monster_collection')->insertBatch($intermediateMonsters);
    }

    // 100 boosters communs + quelques autres
    $intermediateBoosters = [
      [
        'id_user' => $intermediateUserId,
        'id_booster' => 1, // Booster Commun
        'quantity' => 100,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id_user' => $intermediateUserId,
        'id_booster' => 2, // Booster Peu Commun
        'quantity' => 15,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id_user' => $intermediateUserId,
        'id_booster' => 3, // Booster Rare
        'quantity' => 5,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'id_user' => $intermediateUserId,
        'id_booster' => 4, // Booster Épique
        'quantity' => 2,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ]
    ];

    $db->table('booster_collection')->insertBatch($intermediateBoosters);

    // ========== UTILISATEUR DÉBUTANT (id: 3) ==========
    // Récupérer l'ID de l'utilisateur débutant
    $beginnerUserId = $db->query("SELECT id FROM users WHERE email = 'debutant@cardthemall.local'")->getRow()->id;

    // 5 boosters de base (Commun)
    $beginnerBoosters = [
      [
        'id_user' => $beginnerUserId,
        'id_booster' => 1, // Booster Commun
        'quantity' => 5,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ]
    ];

    $db->table('booster_collection')->insertBatch($beginnerBoosters);
  }
}
