<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ElectricMonsterSeeder extends Seeder
{
  public function run(): void
  {
    $monsters = [
      // ============ RARETÉ COMMUN (9 monstres) ============
      // Lignée 1 Commun : 3 évolutions
      ['id' => 235, 'name' => 'Voltix', 'id_rarity' => 1, 'id_type' => 7, 'attack_power' => 24, 'health_points' => 28, 'evolution_stage' => 0, 'description' => 'Une petite décharge électrique.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 236, 'name' => 'Voltron', 'id_rarity' => 1, 'id_type' => 7, 'attack_power' => 39, 'health_points' => 43, 'evolution_stage' => 1, 'description' => 'Un courant électrique puissant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 237, 'name' => 'Voltaris', 'id_rarity' => 1, 'id_type' => 7, 'attack_power' => 54, 'health_points' => 58, 'evolution_stage' => 2, 'description' => 'Une tempête électrique.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Commun : 2 évolutions
      ['id' => 238, 'name' => 'Étinclair', 'id_rarity' => 1, 'id_type' => 7, 'attack_power' => 22, 'health_points' => 30, 'evolution_stage' => 0, 'description' => 'Une étincelle vive.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 239, 'name' => 'Éclairius', 'id_rarity' => 1, 'id_type' => 7, 'attack_power' => 37, 'health_points' => 45, 'evolution_stage' => 1, 'description' => 'Un éclair foudroyant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Commun : 2 évolutions
      ['id' => 240, 'name' => 'Pikabot', 'id_rarity' => 1, 'id_type' => 7, 'attack_power' => 25, 'health_points' => 27, 'evolution_stage' => 0, 'description' => 'Un robot électrique miniature.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 241, 'name' => 'Électrobot', 'id_rarity' => 1, 'id_type' => 7, 'attack_power' => 40, 'health_points' => 42, 'evolution_stage' => 1, 'description' => 'Un robot chargé d\'électricité.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Commun : sans évolution
      ['id' => 242, 'name' => 'Ampoule', 'id_rarity' => 1, 'id_type' => 7, 'attack_power' => 16, 'health_points' => 26, 'evolution_stage' => 0, 'description' => 'Une ampoule électrique animée.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Commun : sans évolution
      ['id' => 243, 'name' => 'Statix', 'id_rarity' => 1, 'id_type' => 7, 'attack_power' => 23, 'health_points' => 25, 'evolution_stage' => 0, 'description' => 'Une charge statique.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ PEU COMMUN (9 monstres) ============
      // Lignée 1 Peu commun : 3 évolutions
      ['id' => 244, 'name' => 'Foudrin', 'id_rarity' => 2, 'id_type' => 7, 'attack_power' => 46, 'health_points' => 48, 'evolution_stage' => 0, 'description' => 'Un esprit de foudre.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 245, 'name' => 'Foudros', 'id_rarity' => 2, 'id_type' => 7, 'attack_power' => 61, 'health_points' => 63, 'evolution_stage' => 1, 'description' => 'Un coup de foudre dévastateur.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 246, 'name' => 'Foudragor', 'id_rarity' => 2, 'id_type' => 7, 'attack_power' => 76, 'health_points' => 78, 'evolution_stage' => 2, 'description' => 'Un dragon de foudre.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Peu commun : 2 évolutions
      ['id' => 247, 'name' => 'Plasma', 'id_rarity' => 2, 'id_type' => 7, 'attack_power' => 44, 'health_points' => 50, 'evolution_stage' => 0, 'description' => 'Une boule de plasma.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 248, 'name' => 'Plasmor', 'id_rarity' => 2, 'id_type' => 7, 'attack_power' => 59, 'health_points' => 65, 'evolution_stage' => 1, 'description' => 'Une tempête de plasma.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Peu commun : 2 évolutions
      ['id' => 249, 'name' => 'Magnéto', 'id_rarity' => 2, 'id_type' => 7, 'attack_power' => 42, 'health_points' => 52, 'evolution_stage' => 0, 'description' => 'Un champ magnétique vivant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 250, 'name' => 'Magnétis', 'id_rarity' => 2, 'id_type' => 7, 'attack_power' => 57, 'health_points' => 67, 'evolution_stage' => 1, 'description' => 'Le maître du magnétisme.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Peu commun : sans évolution
      ['id' => 251, 'name' => 'Courriel', 'id_rarity' => 2, 'id_type' => 7, 'attack_power' => 47, 'health_points' => 51, 'evolution_stage' => 0, 'description' => 'Un courant électrique continu.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Peu commun : sans évolution
      ['id' => 252, 'name' => 'Généralis', 'id_rarity' => 2, 'id_type' => 7, 'attack_power' => 45, 'health_points' => 53, 'evolution_stage' => 0, 'description' => 'Un générateur vivant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ RARE (9 monstres) ============
      // Lignée 1 Rare : 3 évolutions
      ['id' => 253, 'name' => 'Électrus', 'id_rarity' => 3, 'id_type' => 7, 'attack_power' => 72, 'health_points' => 74, 'evolution_stage' => 0, 'description' => 'L\'incarnation de l\'électricité.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 254, 'name' => 'Électron', 'id_rarity' => 3, 'id_type' => 7, 'attack_power' => 87, 'health_points' => 89, 'evolution_stage' => 1, 'description' => 'Le titan électrique.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 255, 'name' => 'Électragon', 'id_rarity' => 3, 'id_type' => 7, 'attack_power' => 102, 'health_points' => 104, 'evolution_stage' => 2, 'description' => 'Le dragon électrique suprême.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Rare : 2 évolutions
      ['id' => 256, 'name' => 'Oragius', 'id_rarity' => 3, 'id_type' => 7, 'attack_power' => 74, 'health_points' => 78, 'evolution_stage' => 0, 'description' => 'L\'esprit de l\'orage.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 257, 'name' => 'Oragedon', 'id_rarity' => 3, 'id_type' => 7, 'attack_power' => 89, 'health_points' => 93, 'evolution_stage' => 1, 'description' => 'Le seigneur de l\'orage.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Rare : 2 évolutions
      ['id' => 258, 'name' => 'Teslor', 'id_rarity' => 3, 'id_type' => 7, 'attack_power' => 76, 'health_points' => 76, 'evolution_stage' => 0, 'description' => 'Une bobine Tesla vivante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 259, 'name' => 'Teslaris', 'id_rarity' => 3, 'id_type' => 7, 'attack_power' => 91, 'health_points' => 91, 'evolution_stage' => 1, 'description' => 'Le maître de l\'énergie.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Rare : sans évolution
      ['id' => 260, 'name' => 'Ampérus', 'id_rarity' => 3, 'id_type' => 7, 'attack_power' => 78, 'health_points' => 82, 'evolution_stage' => 0, 'description' => 'La mesure du courant incarnée.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Rare : sans évolution
      ['id' => 261, 'name' => 'Ionix', 'id_rarity' => 3, 'id_type' => 7, 'attack_power' => 80, 'health_points' => 84, 'evolution_stage' => 0, 'description' => 'Une ionisation vivante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ ÉPIQUE (9 monstres) ============
      // Lignée 1 Épique : 3 évolutions
      ['id' => 262, 'name' => 'Fulguris', 'id_rarity' => 4, 'id_type' => 7, 'attack_power' => 107, 'health_points' => 109, 'evolution_stage' => 0, 'description' => 'La fulgurance incarnée.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 263, 'name' => 'Fulgurion', 'id_rarity' => 4, 'id_type' => 7, 'attack_power' => 122, 'health_points' => 124, 'evolution_stage' => 1, 'description' => 'Le titan fulgurant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 264, 'name' => 'Fulguroctis', 'id_rarity' => 4, 'id_type' => 7, 'attack_power' => 137, 'health_points' => 139, 'evolution_stage' => 2, 'description' => 'Le dieu de la fulgurance.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Épique : 2 évolutions
      ['id' => 265, 'name' => 'Tonitrus', 'id_rarity' => 4, 'id_type' => 7, 'attack_power' => 110, 'health_points' => 114, 'evolution_stage' => 0, 'description' => 'Le tonnerre vivant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 266, 'name' => 'Tonitrax', 'id_rarity' => 4, 'id_type' => 7, 'attack_power' => 125, 'health_points' => 129, 'evolution_stage' => 1, 'description' => 'Le maître du tonnerre.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Épique : 2 évolutions
      ['id' => 267, 'name' => 'Zéphyrus Volt', 'id_rarity' => 4, 'id_type' => 7, 'attack_power' => 105, 'health_points' => 111, 'evolution_stage' => 0, 'description' => 'Le vent électrifié.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 268, 'name' => 'Zéphyrus Magnus', 'id_rarity' => 4, 'id_type' => 7, 'attack_power' => 120, 'health_points' => 126, 'evolution_stage' => 1, 'description' => 'La tempête électrique ultime.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Épique : sans évolution
      ['id' => 269, 'name' => 'Voltaïque', 'id_rarity' => 4, 'id_type' => 7, 'attack_power' => 112, 'health_points' => 118, 'evolution_stage' => 0, 'description' => 'La tension pure.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Épique : sans évolution
      ['id' => 270, 'name' => 'Energis Prime', 'id_rarity' => 4, 'id_type' => 7, 'attack_power' => 114, 'health_points' => 120, 'evolution_stage' => 0, 'description' => 'L\'énergie primordiale.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ LÉGENDAIRES (2 monstres) ============
      ['id' => 271, 'name' => 'Zeus', 'id_rarity' => 5, 'id_type' => 7, 'attack_power' => 168, 'health_points' => 175, 'evolution_stage' => 0, 'description' => 'Le dieu de la foudre et du tonnerre.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 272, 'name' => 'Raijin', 'id_rarity' => 5, 'id_type' => 7, 'attack_power' => 164, 'health_points' => 182, 'evolution_stage' => 0, 'description' => 'Le dieu japonais du tonnerre.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ MYTHIQUE (1 monstre) ============
      ['id' => 273, 'name' => 'Fulmen Primordius', 'id_rarity' => 6, 'id_type' => 7, 'attack_power' => 208, 'health_points' => 215, 'evolution_stage' => 0, 'description' => 'L\'éclair originel, la première étincelle de l\'univers.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
    ];

    $builder = $this->db->table('monster');

    foreach ($monsters as $monster) {
      $builder->insert($monster);
    }
  }
}
