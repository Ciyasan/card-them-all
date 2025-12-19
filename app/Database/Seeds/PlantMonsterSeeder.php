<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PlantMonsterSeeder extends Seeder
{
  public function run(): void
  {
    $monsters = [
      // ============ RARETÉ COMMUN (9 monstres) ============
      // Lignée 1 Commun : 3 évolutions
      ['id' => 40, 'name' => 'Plantule', 'id_rarity' => 1, 'id_type' => 2, 'attack_power' => 18, 'health_points' => 32, 'evolution_stage' => 0, 'description' => 'Une jeune pousse pleine de vie.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 41, 'name' => 'Feuillard', 'id_rarity' => 1, 'id_type' => 2, 'attack_power' => 33, 'health_points' => 47, 'evolution_stage' => 1, 'description' => 'Un buisson aux feuilles tranchantes.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 42, 'name' => 'Arbrisson', 'id_rarity' => 1, 'id_type' => 2, 'attack_power' => 48, 'health_points' => 62, 'evolution_stage' => 2, 'description' => 'Un petit arbre combatif.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Commun : 2 évolutions
      ['id' => 43, 'name' => 'Herbelin', 'id_rarity' => 1, 'id_type' => 2, 'attack_power' => 20, 'health_points' => 30, 'evolution_stage' => 0, 'description' => 'Un brin d\'herbe animé.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 44, 'name' => 'Gazonnix', 'id_rarity' => 1, 'id_type' => 2, 'attack_power' => 35, 'health_points' => 45, 'evolution_stage' => 1, 'description' => 'Un tapis d\'herbe verte.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Commun : 2 évolutions
      ['id' => 45, 'name' => 'Bourgeon', 'id_rarity' => 1, 'id_type' => 2, 'attack_power' => 19, 'health_points' => 31, 'evolution_stage' => 0, 'description' => 'Un petit bourgeon timide.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 46, 'name' => 'Florelin', 'id_rarity' => 1, 'id_type' => 2, 'attack_power' => 34, 'health_points' => 46, 'evolution_stage' => 1, 'description' => 'Une fleur aux pétales colorés.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Commun : sans évolution
      ['id' => 47, 'name' => 'Champinon', 'id_rarity' => 1, 'id_type' => 2, 'attack_power' => 16, 'health_points' => 28, 'evolution_stage' => 0, 'description' => 'Un champignon espiègle.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Commun : sans évolution
      ['id' => 48, 'name' => 'Moussix', 'id_rarity' => 1, 'id_type' => 2, 'attack_power' => 17, 'health_points' => 29, 'evolution_stage' => 0, 'description' => 'Une mousse verdoyante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ PEU COMMUN (9 monstres) ============
      // Lignée 1 Peu commun : 3 évolutions
      ['id' => 49, 'name' => 'Lianix', 'id_rarity' => 2, 'id_type' => 2, 'attack_power' => 38, 'health_points' => 52, 'evolution_stage' => 0, 'description' => 'Une liane rampante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 50, 'name' => 'Lianos', 'id_rarity' => 2, 'id_type' => 2, 'attack_power' => 53, 'health_points' => 67, 'evolution_stage' => 1, 'description' => 'Des lianes étouffantes.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 51, 'name' => 'Lianodonte', 'id_rarity' => 2, 'id_type' => 2, 'attack_power' => 68, 'health_points' => 82, 'evolution_stage' => 2, 'description' => 'Un monstre de lianes.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Peu commun : 2 évolutions
      ['id' => 52, 'name' => 'Florasaure', 'id_rarity' => 2, 'id_type' => 2, 'attack_power' => 40, 'health_points' => 54, 'evolution_stage' => 0, 'description' => 'Une créature fleurie.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 53, 'name' => 'Floradragon', 'id_rarity' => 2, 'id_type' => 2, 'attack_power' => 55, 'health_points' => 69, 'evolution_stage' => 1, 'description' => 'Un dragon de pétales.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Peu commun : 2 évolutions
      ['id' => 54, 'name' => 'Bambolin', 'id_rarity' => 2, 'id_type' => 2, 'attack_power' => 42, 'health_points' => 50, 'evolution_stage' => 0, 'description' => 'Un bambou flexible.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 55, 'name' => 'Bamborus', 'id_rarity' => 2, 'id_type' => 2, 'attack_power' => 57, 'health_points' => 65, 'evolution_stage' => 1, 'description' => 'Une forêt de bambous.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Peu commun : sans évolution
      ['id' => 56, 'name' => 'Épinard', 'id_rarity' => 2, 'id_type' => 2, 'attack_power' => 43, 'health_points' => 53, 'evolution_stage' => 0, 'description' => 'Couvert d\'épines défensives.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Peu commun : sans évolution
      ['id' => 57, 'name' => 'Pétale', 'id_rarity' => 2, 'id_type' => 2, 'attack_power' => 39, 'health_points' => 55, 'evolution_stage' => 0, 'description' => 'Un tourbillon de pétales.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ RARE (9 monstres) ============
      // Lignée 1 Rare : 3 évolutions
      ['id' => 58, 'name' => 'Verdoyant', 'id_rarity' => 3, 'id_type' => 2, 'attack_power' => 63, 'health_points' => 77, 'evolution_stage' => 0, 'description' => 'Un esprit de la forêt.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 59, 'name' => 'Arborex', 'id_rarity' => 3, 'id_type' => 2, 'attack_power' => 78, 'health_points' => 92, 'evolution_stage' => 1, 'description' => 'Un arbre ancien combattant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 60, 'name' => 'Arborius Rex', 'id_rarity' => 3, 'id_type' => 2, 'attack_power' => 93, 'health_points' => 107, 'evolution_stage' => 2, 'description' => 'Le roi des arbres.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Rare : 2 évolutions
      ['id' => 61, 'name' => 'Roncier', 'id_rarity' => 3, 'id_type' => 2, 'attack_power' => 68, 'health_points' => 82, 'evolution_stage' => 0, 'description' => 'Des ronces meurtrières.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 62, 'name' => 'Épindrax', 'id_rarity' => 3, 'id_type' => 2, 'attack_power' => 83, 'health_points' => 97, 'evolution_stage' => 1, 'description' => 'Un dragon d\'épines.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Rare : 2 évolutions
      ['id' => 63, 'name' => 'Frondus', 'id_rarity' => 3, 'id_type' => 2, 'attack_power' => 70, 'health_points' => 80, 'evolution_stage' => 0, 'description' => 'Un feuillage dense et vivant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 64, 'name' => 'Frondosaure', 'id_rarity' => 3, 'id_type' => 2, 'attack_power' => 85, 'health_points' => 95, 'evolution_stage' => 1, 'description' => 'Un dinosaure végétal.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Rare : sans évolution
      ['id' => 65, 'name' => 'Pollinus', 'id_rarity' => 3, 'id_type' => 2, 'attack_power' => 72, 'health_points' => 84, 'evolution_stage' => 0, 'description' => 'Un nuage de pollen allergique.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Rare : sans évolution
      ['id' => 66, 'name' => 'Botanis', 'id_rarity' => 3, 'id_type' => 2, 'attack_power' => 74, 'health_points' => 86, 'evolution_stage' => 0, 'description' => 'L\'essence botanique pure.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ ÉPIQUE (9 monstres) ============
      // Lignée 1 Épique : 3 évolutions
      ['id' => 67, 'name' => 'Chameleonis', 'id_rarity' => 4, 'id_type' => 2, 'attack_power' => 98, 'health_points' => 112, 'evolution_stage' => 0, 'description' => 'Un caméléon de la jungle.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 68, 'name' => 'Iguanix', 'id_rarity' => 4, 'id_type' => 2, 'attack_power' => 113, 'health_points' => 127, 'evolution_stage' => 1, 'description' => 'Un iguane végétal géant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 69, 'name' => 'Varanoctis', 'id_rarity' => 4, 'id_type' => 2, 'attack_power' => 128, 'health_points' => 142, 'evolution_stage' => 2, 'description' => 'Le dragon de Komodo végétal.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Épique : 2 évolutions
      ['id' => 70, 'name' => 'Mantis', 'id_rarity' => 4, 'id_type' => 2, 'attack_power' => 103, 'health_points' => 117, 'evolution_stage' => 0, 'description' => 'Une mante religieuse végétale.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 71, 'name' => 'Mantoctis', 'id_rarity' => 4, 'id_type' => 2, 'attack_power' => 118, 'health_points' => 132, 'evolution_stage' => 1, 'description' => 'La mante religieuse titanesque.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Épique : 2 évolutions
      ['id' => 72, 'name' => 'Ranixus', 'id_rarity' => 4, 'id_type' => 2, 'attack_power' => 100, 'health_points' => 114, 'evolution_stage' => 0, 'description' => 'Une grenouille de la jungle.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 73, 'name' => 'Bufonoctis', 'id_rarity' => 4, 'id_type' => 2, 'attack_power' => 115, 'health_points' => 129, 'evolution_stage' => 1, 'description' => 'Le crapaud géant des marais.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Épique : sans évolution
      ['id' => 74, 'name' => 'Locustix', 'id_rarity' => 4, 'id_type' => 2, 'attack_power' => 106, 'health_points' => 120, 'evolution_stage' => 0, 'description' => 'Une sauterelle destructrice.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Épique : sans évolution
      ['id' => 75, 'name' => 'Koalix', 'id_rarity' => 4, 'id_type' => 2, 'attack_power' => 108, 'health_points' => 122, 'evolution_stage' => 0, 'description' => 'Un koala des eucalyptus.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ LÉGENDAIRES (2 monstres) ============
      ['id' => 76, 'name' => 'Ygdrasyl', 'id_rarity' => 5, 'id_type' => 2, 'attack_power' => 158, 'health_points' => 185, 'evolution_stage' => 0, 'description' => 'L\'arbre monde.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 77, 'name' => 'Gaia Prime', 'id_rarity' => 5, 'id_type' => 2, 'attack_power' => 153, 'health_points' => 192, 'evolution_stage' => 0, 'description' => 'L\'esprit originel de la nature.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ MYTHIQUE (1 monstre) ============
      ['id' => 78, 'name' => 'Chloros Eternis', 'id_rarity' => 6, 'id_type' => 2, 'attack_power' => 198, 'health_points' => 225, 'evolution_stage' => 0, 'description' => 'Le dieu primordial de la végétation.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
    ];

    $builder = $this->db->table('monster');

    foreach ($monsters as $monster) {
      $builder->insert($monster);
    }
  }
}
