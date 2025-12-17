<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class NormalMonsterSeeder extends Seeder
{
  public function run(): void
  {
    $monsters = [
      // ============ RARETÉ COMMUN (9 monstres) ============
      // Lignée 1 Commun : 3 évolutions
      ['id' => 118, 'name' => 'Minou', 'id_rarity' => 1, 'id_type' => 4, 'attack_power' => 21, 'health_points' => 31, 'evolution_stage' => 0, 'description' => 'Un petit chat ordinaire mais combatif.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 119, 'name' => 'Chatus', 'id_rarity' => 1, 'id_type' => 4, 'attack_power' => 36, 'health_points' => 46, 'evolution_stage' => 1, 'description' => 'Un chat plus gros et fort.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 120, 'name' => 'Félinius', 'id_rarity' => 1, 'id_type' => 4, 'attack_power' => 51, 'health_points' => 61, 'evolution_stage' => 2, 'description' => 'Un félin aux griffes acérées.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Commun : 2 évolutions
      ['id' => 121, 'name' => 'Rongeur', 'id_rarity' => 1, 'id_type' => 4, 'attack_power' => 16, 'health_points' => 32, 'evolution_stage' => 0, 'description' => 'Une petite souris rapide.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 122, 'name' => 'Raticus', 'id_rarity' => 1, 'id_type' => 4, 'attack_power' => 31, 'health_points' => 47, 'evolution_stage' => 1, 'description' => 'Un rat aux dents tranchantes.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Commun : 2 évolutions
      ['id' => 123, 'name' => 'Cabot', 'id_rarity' => 1, 'id_type' => 4, 'attack_power' => 22, 'health_points' => 30, 'evolution_stage' => 0, 'description' => 'Un petit chien fidèle.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 124, 'name' => 'Canisor', 'id_rarity' => 1, 'id_type' => 4, 'attack_power' => 37, 'health_points' => 45, 'evolution_stage' => 1, 'description' => 'Un chien de garde féroce.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Commun : sans évolution
      ['id' => 125, 'name' => 'Lapinou', 'id_rarity' => 1, 'id_type' => 4, 'attack_power' => 14, 'health_points' => 26, 'evolution_stage' => 0, 'description' => 'Un lapin tout mignon.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Commun : sans évolution
      ['id' => 126, 'name' => 'Écureuil', 'id_rarity' => 1, 'id_type' => 4, 'attack_power' => 15, 'health_points' => 27, 'evolution_stage' => 0, 'description' => 'Un écureuil vif et agile.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ PEU COMMUN (9 monstres) ============
      // Lignée 1 Peu commun : 3 évolutions
      ['id' => 127, 'name' => 'Lupelin', 'id_rarity' => 2, 'id_type' => 4, 'attack_power' => 37, 'health_points' => 53, 'evolution_stage' => 0, 'description' => 'Un louveteau sauvage.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 128, 'name' => 'Lupus', 'id_rarity' => 2, 'id_type' => 4, 'attack_power' => 52, 'health_points' => 68, 'evolution_stage' => 1, 'description' => 'Un loup redoutable.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 129, 'name' => 'Lupodonte', 'id_rarity' => 2, 'id_type' => 4, 'attack_power' => 67, 'health_points' => 83, 'evolution_stage' => 2, 'description' => 'Le loup alpha ancestral.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Peu commun : 2 évolutions
      ['id' => 130, 'name' => 'Renardeau', 'id_rarity' => 2, 'id_type' => 4, 'attack_power' => 40, 'health_points' => 50, 'evolution_stage' => 0, 'description' => 'Un renard rusé.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 131, 'name' => 'Vulpéon', 'id_rarity' => 2, 'id_type' => 4, 'attack_power' => 55, 'health_points' => 65, 'evolution_stage' => 1, 'description' => 'Le renard rusé majeur.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Peu commun : 2 évolutions
      ['id' => 132, 'name' => 'Cervidé', 'id_rarity' => 2, 'id_type' => 4, 'attack_power' => 38, 'health_points' => 54, 'evolution_stage' => 0, 'description' => 'Un jeune cerf gracieux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 133, 'name' => 'Cervulon', 'id_rarity' => 2, 'id_type' => 4, 'attack_power' => 53, 'health_points' => 69, 'evolution_stage' => 1, 'description' => 'Un cerf majestueux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Peu commun : sans évolution
      ['id' => 134, 'name' => 'Blaireau', 'id_rarity' => 2, 'id_type' => 4, 'attack_power' => 45, 'health_points' => 55, 'evolution_stage' => 0, 'description' => 'Un blaireau têtu et fort.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Peu commun : sans évolution
      ['id' => 135, 'name' => 'Hérissor', 'id_rarity' => 2, 'id_type' => 4, 'attack_power' => 41, 'health_points' => 51, 'evolution_stage' => 0, 'description' => 'Un hérisson aux piquants défensifs.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ RARE (9 monstres) ============
      // Lignée 1 Rare : 3 évolutions
      ['id' => 136, 'name' => 'Panthéon', 'id_rarity' => 3, 'id_type' => 4, 'attack_power' => 64, 'health_points' => 78, 'evolution_stage' => 0, 'description' => 'Une panthère agile et mortelle.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 137, 'name' => 'Tigron', 'id_rarity' => 3, 'id_type' => 4, 'attack_power' => 79, 'health_points' => 93, 'evolution_stage' => 1, 'description' => 'Un tigre majestueux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 138, 'name' => 'Tigron Rex', 'id_rarity' => 3, 'id_type' => 4, 'attack_power' => 94, 'health_points' => 108, 'evolution_stage' => 2, 'description' => 'Le roi des tigres.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Rare : 2 évolutions
      ['id' => 139, 'name' => 'Aviarus', 'id_rarity' => 3, 'id_type' => 4, 'attack_power' => 67, 'health_points' => 81, 'evolution_stage' => 0, 'description' => 'Un oiseau de proie.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 140, 'name' => 'Aquilior', 'id_rarity' => 3, 'id_type' => 4, 'attack_power' => 82, 'health_points' => 96, 'evolution_stage' => 1, 'description' => 'Un aigle royal gigantesque.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Rare : 2 évolutions
      ['id' => 141, 'name' => 'Serpentin', 'id_rarity' => 3, 'id_type' => 4, 'attack_power' => 70, 'health_points' => 78, 'evolution_stage' => 0, 'description' => 'Un serpent venimeux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 142, 'name' => 'Serpendros', 'id_rarity' => 3, 'id_type' => 4, 'attack_power' => 85, 'health_points' => 93, 'evolution_stage' => 1, 'description' => 'Un serpent colossal.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Rare : sans évolution
      ['id' => 143, 'name' => 'Rhinocer', 'id_rarity' => 3, 'id_type' => 4, 'attack_power' => 76, 'health_points' => 86, 'evolution_stage' => 0, 'description' => 'Un rhinocéros blindé.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Rare : sans évolution
      ['id' => 144, 'name' => 'Crocodilus', 'id_rarity' => 3, 'id_type' => 4, 'attack_power' => 74, 'health_points' => 84, 'evolution_stage' => 0, 'description' => 'Un crocodile géant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ ÉPIQUE (9 monstres) ============
      // Lignée 1 Épique : 3 évolutions
      ['id' => 145, 'name' => 'Léonar', 'id_rarity' => 4, 'id_type' => 4, 'attack_power' => 99, 'health_points' => 113, 'evolution_stage' => 0, 'description' => 'Un lion noble et puissant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 146, 'name' => 'Léonis', 'id_rarity' => 4, 'id_type' => 4, 'attack_power' => 114, 'health_points' => 128, 'evolution_stage' => 1, 'description' => 'Le lion alpha majestueux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 147, 'name' => 'Léonis Rex', 'id_rarity' => 4, 'id_type' => 4, 'attack_power' => 129, 'health_points' => 143, 'evolution_stage' => 2, 'description' => 'Le roi lion ultime.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Épique : 2 évolutions
      ['id' => 148, 'name' => 'Ursidius', 'id_rarity' => 4, 'id_type' => 4, 'attack_power' => 104, 'health_points' => 118, 'evolution_stage' => 0, 'description' => 'Un ours colossal.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 149, 'name' => 'Ursadon', 'id_rarity' => 4, 'id_type' => 4, 'attack_power' => 119, 'health_points' => 133, 'evolution_stage' => 1, 'description' => 'Le titan ursidé.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Épique : 2 évolutions
      ['id' => 150, 'name' => 'Gorillus', 'id_rarity' => 4, 'id_type' => 4, 'attack_power' => 107, 'health_points' => 115, 'evolution_stage' => 0, 'description' => 'Un gorille titanesque.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 151, 'name' => 'Gorilloctis', 'id_rarity' => 4, 'id_type' => 4, 'attack_power' => 122, 'health_points' => 130, 'evolution_stage' => 1, 'description' => 'Le roi kong suprême.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Épique : sans évolution
      ['id' => 152, 'name' => 'Éléphantos', 'id_rarity' => 4, 'id_type' => 4, 'attack_power' => 110, 'health_points' => 125, 'evolution_stage' => 0, 'description' => 'Un éléphant géant et sage.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Épique : sans évolution
      ['id' => 153, 'name' => 'Mammouth', 'id_rarity' => 4, 'id_type' => 4, 'attack_power' => 112, 'health_points' => 122, 'evolution_stage' => 0, 'description' => 'Un mammouth préhistorique.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ LÉGENDAIRES (2 monstres) ============
      ['id' => 154, 'name' => 'Primalis', 'id_rarity' => 5, 'id_type' => 4, 'attack_power' => 157, 'health_points' => 186, 'evolution_stage' => 0, 'description' => 'La créature ancestrale originelle.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 155, 'name' => 'Chimère Royale', 'id_rarity' => 5, 'id_type' => 4, 'attack_power' => 152, 'health_points' => 193, 'evolution_stage' => 0, 'description' => 'Une fusion mythique de créatures légendaires.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ MYTHIQUE (1 monstre) ============
      ['id' => 156, 'name' => 'Genesis Bestia', 'id_rarity' => 6, 'id_type' => 4, 'attack_power' => 197, 'health_points' => 226, 'evolution_stage' => 0, 'description' => 'L\'essence de toute vie animale.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
    ];

    $builder = $this->db->table('monster');

    foreach ($monsters as $monster) {
      $builder->insert($monster);
    }
  }
}
