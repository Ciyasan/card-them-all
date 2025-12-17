<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AirMonsterSeeder extends Seeder
{
  public function run(): void
  {
    $monsters = [
      // ============ RARETÉ COMMUN (9 monstres) ============
      // Lignée 1 Commun : 3 évolutions
      ['id' => 274, 'name' => 'Briselin', 'id_rarity' => 1, 'id_type' => 8, 'attack_power' => 26, 'health_points' => 26, 'evolution_stage' => 0, 'description' => 'Une petite brise légère.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 275, 'name' => 'Briseus', 'id_rarity' => 1, 'id_type' => 8, 'attack_power' => 41, 'health_points' => 41, 'evolution_stage' => 1, 'description' => 'Un vent puissant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 276, 'name' => 'Briséthor', 'id_rarity' => 1, 'id_type' => 8, 'attack_power' => 56, 'health_points' => 56, 'evolution_stage' => 2, 'description' => 'Une tornade dévastatrice.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Commun : 2 évolutions
      ['id' => 277, 'name' => 'Plumix', 'id_rarity' => 1, 'id_type' => 8, 'attack_power' => 24, 'health_points' => 28, 'evolution_stage' => 0, 'description' => 'Une plume volante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 278, 'name' => 'Aviorix', 'id_rarity' => 1, 'id_type' => 8, 'attack_power' => 39, 'health_points' => 43, 'evolution_stage' => 1, 'description' => 'Un oiseau du vent.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Commun : 2 évolutions
      ['id' => 279, 'name' => 'Courantin', 'id_rarity' => 1, 'id_type' => 8, 'attack_power' => 22, 'health_points' => 30, 'evolution_stage' => 0, 'description' => 'Un courant d\'air faible.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 280, 'name' => 'Courantix', 'id_rarity' => 1, 'id_type' => 8, 'attack_power' => 37, 'health_points' => 45, 'evolution_stage' => 1, 'description' => 'Un vent tourbillonnant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Commun : sans évolution
      ['id' => 281, 'name' => 'Nuagix', 'id_rarity' => 1, 'id_type' => 8, 'attack_power' => 18, 'health_points' => 32, 'evolution_stage' => 0, 'description' => 'Un petit nuage blanc.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Commun : sans évolution
      ['id' => 282, 'name' => 'Soufflis', 'id_rarity' => 1, 'id_type' => 8, 'attack_power' => 23, 'health_points' => 25, 'evolution_stage' => 0, 'description' => 'Un souffle léger.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ PEU COMMUN (9 monstres) ============
      // Lignée 1 Peu commun : 3 évolutions
      ['id' => 283, 'name' => 'Zéphix', 'id_rarity' => 2, 'id_type' => 8, 'attack_power' => 48, 'health_points' => 46, 'evolution_stage' => 0, 'description' => 'Le vent d\'ouest.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 284, 'name' => 'Zéphyros', 'id_rarity' => 2, 'id_type' => 8, 'attack_power' => 63, 'health_points' => 61, 'evolution_stage' => 1, 'description' => 'Le maître du vent d\'ouest.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 285, 'name' => 'Zéphyrodonte', 'id_rarity' => 2, 'id_type' => 8, 'attack_power' => 78, 'health_points' => 76, 'evolution_stage' => 2, 'description' => 'Le dragon des vents.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Peu commun : 2 évolutions
      ['id' => 286, 'name' => 'Cyclis', 'id_rarity' => 2, 'id_type' => 8, 'attack_power' => 44, 'health_points' => 50, 'evolution_stage' => 0, 'description' => 'Un petit cyclone.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 287, 'name' => 'Cyclonis', 'id_rarity' => 2, 'id_type' => 8, 'attack_power' => 59, 'health_points' => 65, 'evolution_stage' => 1, 'description' => 'Un cyclone dévastateur.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Peu commun : 2 évolutions
      ['id' => 288, 'name' => 'Faucorin', 'id_rarity' => 2, 'id_type' => 8, 'attack_power' => 46, 'health_points' => 48, 'evolution_stage' => 0, 'description' => 'Un faucon du vent.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 289, 'name' => 'Faucorius', 'id_rarity' => 2, 'id_type' => 8, 'attack_power' => 61, 'health_points' => 63, 'evolution_stage' => 1, 'description' => 'Le seigneur faucon.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Peu commun : sans évolution
      ['id' => 290, 'name' => 'Ventorus', 'id_rarity' => 2, 'id_type' => 8, 'attack_power' => 50, 'health_points' => 48, 'evolution_stage' => 0, 'description' => 'Un vent violent.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Peu commun : sans évolution
      ['id' => 291, 'name' => 'Bourrasque', 'id_rarity' => 2, 'id_type' => 8, 'attack_power' => 47, 'health_points' => 51, 'evolution_stage' => 0, 'description' => 'Une bourrasque soudaine.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ RARE (9 monstres) ============
      // Lignée 1 Rare : 3 évolutions
      ['id' => 292, 'name' => 'Tempestus', 'id_rarity' => 3, 'id_type' => 8, 'attack_power' => 76, 'health_points' => 70, 'evolution_stage' => 0, 'description' => 'L\'esprit de la tempête.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 293, 'name' => 'Tempestior', 'id_rarity' => 3, 'id_type' => 8, 'attack_power' => 91, 'health_points' => 85, 'evolution_stage' => 1, 'description' => 'Le seigneur de la tempête.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 294, 'name' => 'Tempestagon', 'id_rarity' => 3, 'id_type' => 8, 'attack_power' => 106, 'health_points' => 100, 'evolution_stage' => 2, 'description' => 'Le dragon des tempêtes.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Rare : 2 évolutions
      ['id' => 295, 'name' => 'Aquilus', 'id_rarity' => 3, 'id_type' => 8, 'attack_power' => 74, 'health_points' => 72, 'evolution_stage' => 0, 'description' => 'Un aigle majestueux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 296, 'name' => 'Aquilonis', 'id_rarity' => 3, 'id_type' => 8, 'attack_power' => 89, 'health_points' => 87, 'evolution_stage' => 1, 'description' => 'Le roi des cieux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Rare : 2 évolutions
      ['id' => 297, 'name' => 'Tornadus', 'id_rarity' => 3, 'id_type' => 8, 'attack_power' => 78, 'health_points' => 74, 'evolution_stage' => 0, 'description' => 'Une tornade furieuse.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 298, 'name' => 'Tornadior', 'id_rarity' => 3, 'id_type' => 8, 'attack_power' => 93, 'health_points' => 89, 'evolution_stage' => 1, 'description' => 'Le maître des tornades.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Rare : sans évolution
      ['id' => 299, 'name' => 'Sirocco', 'id_rarity' => 3, 'id_type' => 8, 'attack_power' => 82, 'health_points' => 78, 'evolution_stage' => 0, 'description' => 'Le vent du désert.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Rare : sans évolution
      ['id' => 300, 'name' => 'Mistral', 'id_rarity' => 3, 'id_type' => 8, 'attack_power' => 80, 'health_points' => 80, 'evolution_stage' => 0, 'description' => 'Le vent du nord.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ ÉPIQUE (9 monstres) ============
      // Lignée 1 Épique : 3 évolutions
      ['id' => 301, 'name' => 'Ouragix', 'id_rarity' => 4, 'id_type' => 8, 'attack_power' => 112, 'health_points' => 105, 'evolution_stage' => 0, 'description' => 'Un ouragan naissant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 302, 'name' => 'Ouragius', 'id_rarity' => 4, 'id_type' => 8, 'attack_power' => 127, 'health_points' => 120, 'evolution_stage' => 1, 'description' => 'Un ouragan dévastateur.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 303, 'name' => 'Ouragoctis', 'id_rarity' => 4, 'id_type' => 8, 'attack_power' => 142, 'health_points' => 135, 'evolution_stage' => 2, 'description' => 'Le dieu des ouragans.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Épique : 2 évolutions
      ['id' => 304, 'name' => 'Phénixis Aéris', 'id_rarity' => 4, 'id_type' => 8, 'attack_power' => 110, 'health_points' => 110, 'evolution_stage' => 0, 'description' => 'Le phénix du vent.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 305, 'name' => 'Phénixis Rex', 'id_rarity' => 4, 'id_type' => 8, 'attack_power' => 125, 'health_points' => 125, 'evolution_stage' => 1, 'description' => 'Le roi phénix céleste.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Épique : 2 évolutions
      ['id' => 306, 'name' => 'Ventopex', 'id_rarity' => 4, 'id_type' => 8, 'attack_power' => 108, 'health_points' => 108, 'evolution_stage' => 0, 'description' => 'Le sommet du vent.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 307, 'name' => 'Ventorex', 'id_rarity' => 4, 'id_type' => 8, 'attack_power' => 123, 'health_points' => 123, 'evolution_stage' => 1, 'description' => 'Le roi des vents.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Épique : sans évolution
      ['id' => 308, 'name' => 'Typhonis', 'id_rarity' => 4, 'id_type' => 8, 'attack_power' => 115, 'health_points' => 115, 'evolution_stage' => 0, 'description' => 'Le typhon destructeur.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Épique : sans évolution
      ['id' => 309, 'name' => 'Aetherion', 'id_rarity' => 4, 'id_type' => 8, 'attack_power' => 118, 'health_points' => 118, 'evolution_stage' => 0, 'description' => 'L\'esprit de l\'éther.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ LÉGENDAIRES (2 monstres) ============
      ['id' => 310, 'name' => 'Éole', 'id_rarity' => 5, 'id_type' => 8, 'attack_power' => 172, 'health_points' => 170, 'evolution_stage' => 0, 'description' => 'Le dieu des vents.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 311, 'name' => 'Fujin', 'id_rarity' => 5, 'id_type' => 8, 'attack_power' => 170, 'health_points' => 178, 'evolution_stage' => 0, 'description' => 'Le dieu japonais du vent.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ MYTHIQUE (1 monstre) ============
      ['id' => 312, 'name' => 'Ventus Primordialis', 'id_rarity' => 6, 'id_type' => 8, 'attack_power' => 212, 'health_points' => 208, 'evolution_stage' => 0, 'description' => 'Le premier souffle de vie, le vent originel.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
    ];

    $builder = $this->db->table('monster');

    foreach ($monsters as $monster) {
      $builder->insert($monster);
    }
  }
}
