<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EarthMonsterSeeder extends Seeder
{
  public function run(): void
  {
    $monsters = [
      // ============ RARETÉ COMMUN (9 monstres) ============
      // Lignée 1 Commun : 3 évolutions
      ['id' => 313, 'name' => 'Caillotin', 'id_rarity' => 1, 'id_type' => 9, 'attack_power' => 20, 'health_points' => 34, 'evolution_stage' => 0, 'description' => 'Un petit caillou vivant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 314, 'name' => 'Rocheus', 'id_rarity' => 1, 'id_type' => 9, 'attack_power' => 35, 'health_points' => 49, 'evolution_stage' => 1, 'description' => 'Un rocher imposant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 315, 'name' => 'Rochardus', 'id_rarity' => 1, 'id_type' => 9, 'attack_power' => 50, 'health_points' => 64, 'evolution_stage' => 2, 'description' => 'Un titan de pierre.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Commun : 2 évolutions
      ['id' => 316, 'name' => 'Terrix', 'id_rarity' => 1, 'id_type' => 9, 'attack_power' => 22, 'health_points' => 32, 'evolution_stage' => 0, 'description' => 'Une motte de terre.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 317, 'name' => 'Terradus', 'id_rarity' => 1, 'id_type' => 9, 'attack_power' => 37, 'health_points' => 47, 'evolution_stage' => 1, 'description' => 'Un golem de terre.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Commun : 2 évolutions
      ['id' => 318, 'name' => 'Sablix', 'id_rarity' => 1, 'id_type' => 9, 'attack_power' => 18, 'health_points' => 36, 'evolution_stage' => 0, 'description' => 'Un esprit du sable.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 319, 'name' => 'Sablorus', 'id_rarity' => 1, 'id_type' => 9, 'attack_power' => 33, 'health_points' => 51, 'evolution_stage' => 1, 'description' => 'Un tourbillon de sable.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Commun : sans évolution
      ['id' => 320, 'name' => 'Glaisix', 'id_rarity' => 1, 'id_type' => 9, 'attack_power' => 16, 'health_points' => 34, 'evolution_stage' => 0, 'description' => 'Une boule d\'argile.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Commun : sans évolution
      ['id' => 321, 'name' => 'Gravilix', 'id_rarity' => 1, 'id_type' => 9, 'attack_power' => 21, 'health_points' => 29, 'evolution_stage' => 0, 'description' => 'Un petit gravier animé.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ PEU COMMUN (9 monstres) ============
      // Lignée 1 Peu commun : 3 évolutions
      ['id' => 322, 'name' => 'Granitix', 'id_rarity' => 2, 'id_type' => 9, 'attack_power' => 42, 'health_points' => 52, 'evolution_stage' => 0, 'description' => 'Un bloc de granit.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 323, 'name' => 'Granitius', 'id_rarity' => 2, 'id_type' => 9, 'attack_power' => 57, 'health_points' => 67, 'evolution_stage' => 1, 'description' => 'Le titan de granit.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 324, 'name' => 'Granigor', 'id_rarity' => 2, 'id_type' => 9, 'attack_power' => 72, 'health_points' => 82, 'evolution_stage' => 2, 'description' => 'Le dragon de granit.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Peu commun : 2 évolutions
      ['id' => 325, 'name' => 'Quarzis', 'id_rarity' => 2, 'id_type' => 9, 'attack_power' => 44, 'health_points' => 50, 'evolution_stage' => 0, 'description' => 'Un cristal de quartz.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 326, 'name' => 'Quarzalis', 'id_rarity' => 2, 'id_type' => 9, 'attack_power' => 59, 'health_points' => 65, 'evolution_stage' => 1, 'description' => 'Le gardien de cristal.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Peu commun : 2 évolutions
      ['id' => 327, 'name' => 'Stalactin', 'id_rarity' => 2, 'id_type' => 9, 'attack_power' => 40, 'health_points' => 54, 'evolution_stage' => 0, 'description' => 'Une stalactite vivante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 328, 'name' => 'Stalactius', 'id_rarity' => 2, 'id_type' => 9, 'attack_power' => 55, 'health_points' => 69, 'evolution_stage' => 1, 'description' => 'Le seigneur des cavernes.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Peu commun : sans évolution
      ['id' => 329, 'name' => 'Silex', 'id_rarity' => 2, 'id_type' => 9, 'attack_power' => 48, 'health_points' => 50, 'evolution_stage' => 0, 'description' => 'Une pierre taillée.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Peu commun : sans évolution
      ['id' => 330, 'name' => 'Minéris', 'id_rarity' => 2, 'id_type' => 9, 'attack_power' => 43, 'health_points' => 55, 'evolution_stage' => 0, 'description' => 'Un minerai précieux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ RARE (9 monstres) ============
      // Lignée 1 Rare : 3 évolutions
      ['id' => 331, 'name' => 'Golemius', 'id_rarity' => 3, 'id_type' => 9, 'attack_power' => 68, 'health_points' => 78, 'evolution_stage' => 0, 'description' => 'Un golem de pierre ancestral.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 332, 'name' => 'Golemor', 'id_rarity' => 3, 'id_type' => 9, 'attack_power' => 83, 'health_points' => 93, 'evolution_stage' => 1, 'description' => 'Le titan golem.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 333, 'name' => 'Golemagon', 'id_rarity' => 3, 'id_type' => 9, 'attack_power' => 98, 'health_points' => 108, 'evolution_stage' => 2, 'description' => 'Le dragon golem.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Rare : 2 évolutions
      ['id' => 334, 'name' => 'Diamantix', 'id_rarity' => 3, 'id_type' => 9, 'attack_power' => 70, 'health_points' => 76, 'evolution_stage' => 0, 'description' => 'Un diamant vivant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 335, 'name' => 'Diamantalis', 'id_rarity' => 3, 'id_type' => 9, 'attack_power' => 85, 'health_points' => 91, 'evolution_stage' => 1, 'description' => 'Le roi des gemmes.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Rare : 2 évolutions
      ['id' => 336, 'name' => 'Séismix', 'id_rarity' => 3, 'id_type' => 9, 'attack_power' => 74, 'health_points' => 80, 'evolution_stage' => 0, 'description' => 'Un tremblement de terre.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 337, 'name' => 'Séismor', 'id_rarity' => 3, 'id_type' => 9, 'attack_power' => 89, 'health_points' => 95, 'evolution_stage' => 1, 'description' => 'Le maître des séismes.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Rare : sans évolution
      ['id' => 338, 'name' => 'Obsidiis', 'id_rarity' => 3, 'id_type' => 9, 'attack_power' => 78, 'health_points' => 82, 'evolution_stage' => 0, 'description' => 'L\'obsidienne noire.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Rare : sans évolution
      ['id' => 339, 'name' => 'Marbralis', 'id_rarity' => 3, 'id_type' => 9, 'attack_power' => 76, 'health_points' => 84, 'evolution_stage' => 0, 'description' => 'Le marbre éternel.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ ÉPIQUE (9 monstres) ============
      // Lignée 1 Épique : 3 évolutions
      ['id' => 340, 'name' => 'Lithorus', 'id_rarity' => 4, 'id_type' => 9, 'attack_power' => 103, 'health_points' => 113, 'evolution_stage' => 0, 'description' => 'L\'esprit de la roche.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 341, 'name' => 'Lithorax', 'id_rarity' => 4, 'id_type' => 9, 'attack_power' => 118, 'health_points' => 128, 'evolution_stage' => 1, 'description' => 'Le titan de roche.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 342, 'name' => 'Lithodonte', 'id_rarity' => 4, 'id_type' => 9, 'attack_power' => 133, 'health_points' => 143, 'evolution_stage' => 2, 'description' => 'Le dieu de la pierre.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Épique : 2 évolutions
      ['id' => 343, 'name' => 'Adamantix', 'id_rarity' => 4, 'id_type' => 9, 'attack_power' => 106, 'health_points' => 116, 'evolution_stage' => 0, 'description' => 'Le métal indestructible.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 344, 'name' => 'Adamantis Rex', 'id_rarity' => 4, 'id_type' => 9, 'attack_power' => 121, 'health_points' => 131, 'evolution_stage' => 1, 'description' => 'Le roi indestructible.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Épique : 2 évolutions
      ['id' => 345, 'name' => 'Montagnard', 'id_rarity' => 4, 'id_type' => 9, 'attack_power' => 108, 'health_points' => 118, 'evolution_stage' => 0, 'description' => 'L\'esprit de la montagne.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 346, 'name' => 'Montagnorius', 'id_rarity' => 4, 'id_type' => 9, 'attack_power' => 123, 'health_points' => 133, 'evolution_stage' => 1, 'description' => 'Le titan des montagnes.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Épique : sans évolution
      ['id' => 347, 'name' => 'Pétronis', 'id_rarity' => 4, 'id_type' => 9, 'attack_power' => 112, 'health_points' => 122, 'evolution_stage' => 0, 'description' => 'Le pouvoir de pétrification.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Épique : sans évolution
      ['id' => 348, 'name' => 'Telluris Prime', 'id_rarity' => 4, 'id_type' => 9, 'attack_power' => 110, 'health_points' => 124, 'evolution_stage' => 0, 'description' => 'L\'essence de la terre.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ LÉGENDAIRES (2 monstres) ============
      ['id' => 349, 'name' => 'Gaïa', 'id_rarity' => 5, 'id_type' => 9, 'attack_power' => 160, 'health_points' => 188, 'evolution_stage' => 0, 'description' => 'La déesse de la terre.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 350, 'name' => 'Atlas', 'id_rarity' => 5, 'id_type' => 9, 'attack_power' => 168, 'health_points' => 180, 'evolution_stage' => 0, 'description' => 'Le titan qui porte le monde.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ MYTHIQUE (1 monstre) ============
      ['id' => 351, 'name' => 'Terra Aeterna', 'id_rarity' => 6, 'id_type' => 9, 'attack_power' => 204, 'health_points' => 222, 'evolution_stage' => 0, 'description' => 'La terre éternelle, la fondation de toute vie.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
    ];

    $builder = $this->db->table('monster');

    foreach ($monsters as $monster) {
      $builder->insert($monster);
    }
  }
}
