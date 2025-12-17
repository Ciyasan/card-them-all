<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class WaterMonsterSeeder extends Seeder
{
  public function run(): void
  {
    $monsters = [
      // ============ RARETÉ COMMUN (9 monstres) ============
      // Lignée 1 Commun : 3 évolutions
      ['id' => 79, 'name' => 'Gouttelette', 'id_rarity' => 1, 'id_type' => 3, 'attack_power' => 19, 'health_points' => 33, 'evolution_stage' => 0, 'description' => 'Une simple goutte d\'eau dotée de conscience.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 80, 'name' => 'Flaquix', 'id_rarity' => 1, 'id_type' => 3, 'attack_power' => 34, 'health_points' => 48, 'evolution_stage' => 1, 'description' => 'Une flaque d\'eau qui glisse.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 81, 'name' => 'Ondulus', 'id_rarity' => 1, 'id_type' => 3, 'attack_power' => 49, 'health_points' => 63, 'evolution_stage' => 2, 'description' => 'Des ondulations puissantes.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Commun : 2 évolutions
      ['id' => 82, 'name' => 'Bulbule', 'id_rarity' => 1, 'id_type' => 3, 'attack_power' => 17, 'health_points' => 31, 'evolution_stage' => 0, 'description' => 'Une bulle d\'eau flottante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 83, 'name' => 'Bubulon', 'id_rarity' => 1, 'id_type' => 3, 'attack_power' => 32, 'health_points' => 46, 'evolution_stage' => 1, 'description' => 'Un amas de bulles.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Commun : 2 évolutions
      ['id' => 84, 'name' => 'Ruisselin', 'id_rarity' => 1, 'id_type' => 3, 'attack_power' => 21, 'health_points' => 29, 'evolution_stage' => 0, 'description' => 'Un petit ruisseau vivant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 85, 'name' => 'Rivulus', 'id_rarity' => 1, 'id_type' => 3, 'attack_power' => 36, 'health_points' => 44, 'evolution_stage' => 1, 'description' => 'Une rivière rapide.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Commun : sans évolution
      ['id' => 86, 'name' => 'Flaquet', 'id_rarity' => 1, 'id_type' => 3, 'attack_power' => 18, 'health_points' => 26, 'evolution_stage' => 0, 'description' => 'Une flaque timide.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Commun : sans évolution
      ['id' => 87, 'name' => 'Perlot', 'id_rarity' => 1, 'id_type' => 3, 'attack_power' => 20, 'health_points' => 28, 'evolution_stage' => 0, 'description' => 'Une perle d\'eau brillante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ PEU COMMUN (9 monstres) ============
      // Lignée 1 Peu commun : 3 évolutions
      ['id' => 88, 'name' => 'Aquavix', 'id_rarity' => 2, 'id_type' => 3, 'attack_power' => 41, 'health_points' => 51, 'evolution_stage' => 0, 'description' => 'Un esprit aquatique joueur.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 89, 'name' => 'Aquavague', 'id_rarity' => 2, 'id_type' => 3, 'attack_power' => 56, 'health_points' => 66, 'evolution_stage' => 1, 'description' => 'Une vague déferlante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 90, 'name' => 'Aquadragon', 'id_rarity' => 2, 'id_type' => 3, 'attack_power' => 71, 'health_points' => 81, 'evolution_stage' => 2, 'description' => 'Un dragon des mers.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Peu commun : 2 évolutions
      ['id' => 91, 'name' => 'Écumor', 'id_rarity' => 2, 'id_type' => 3, 'attack_power' => 39, 'health_points' => 53, 'evolution_stage' => 0, 'description' => 'Un amas d\'écume.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 92, 'name' => 'Écumandre', 'id_rarity' => 2, 'id_type' => 3, 'attack_power' => 54, 'health_points' => 68, 'evolution_stage' => 1, 'description' => 'Une créature d\'écume.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Peu commun : 2 évolutions
      ['id' => 93, 'name' => 'Naiadis', 'id_rarity' => 2, 'id_type' => 3, 'attack_power' => 43, 'health_points' => 49, 'evolution_stage' => 0, 'description' => 'Une nymphe des eaux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 94, 'name' => 'Naiadrax', 'id_rarity' => 2, 'id_type' => 3, 'attack_power' => 58, 'health_points' => 64, 'evolution_stage' => 1, 'description' => 'La gardienne aquatique.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Peu commun : sans évolution
      ['id' => 95, 'name' => 'Corallin', 'id_rarity' => 2, 'id_type' => 3, 'attack_power' => 44, 'health_points' => 54, 'evolution_stage' => 0, 'description' => 'Un corail vivant et coloré.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Peu commun : sans évolution
      ['id' => 96, 'name' => 'Torrentis', 'id_rarity' => 2, 'id_type' => 3, 'attack_power' => 42, 'health_points' => 52, 'evolution_stage' => 0, 'description' => 'Un torrent impétueux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ RARE (9 monstres) ============
      // Lignée 1 Rare : 3 évolutions
      ['id' => 97, 'name' => 'Marinus', 'id_rarity' => 3, 'id_type' => 3, 'attack_power' => 66, 'health_points' => 76, 'evolution_stage' => 0, 'description' => 'Une créature des profondeurs.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 98, 'name' => 'Marinthos', 'id_rarity' => 3, 'id_type' => 3, 'attack_power' => 81, 'health_points' => 91, 'evolution_stage' => 1, 'description' => 'Le seigneur des abysses.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 99, 'name' => 'Marindros Rex', 'id_rarity' => 3, 'id_type' => 3, 'attack_power' => 96, 'health_points' => 106, 'evolution_stage' => 2, 'description' => 'Le roi des océans profonds.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Rare : 2 évolutions
      ['id' => 100, 'name' => 'Cascados', 'id_rarity' => 3, 'id_type' => 3, 'attack_power' => 71, 'health_points' => 81, 'evolution_stage' => 0, 'description' => 'Une cascade vivante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 101, 'name' => 'Catarax', 'id_rarity' => 3, 'id_type' => 3, 'attack_power' => 86, 'health_points' => 96, 'evolution_stage' => 1, 'description' => 'Une cataracte dévastatrice.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Rare : 2 évolutions
      ['id' => 102, 'name' => 'Vaporin', 'id_rarity' => 3, 'id_type' => 3, 'attack_power' => 69, 'health_points' => 79, 'evolution_stage' => 0, 'description' => 'Un esprit de vapeur.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 103, 'name' => 'Vaporon', 'id_rarity' => 3, 'id_type' => 3, 'attack_power' => 84, 'health_points' => 94, 'evolution_stage' => 1, 'description' => 'Le maître de la vapeur.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Rare : sans évolution
      ['id' => 104, 'name' => 'Hydrus', 'id_rarity' => 3, 'id_type' => 3, 'attack_power' => 73, 'health_points' => 83, 'evolution_stage' => 0, 'description' => 'L\'essence de l\'eau pure.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Rare : sans évolution
      ['id' => 105, 'name' => 'Abyssal', 'id_rarity' => 3, 'id_type' => 3, 'attack_power' => 75, 'health_points' => 85, 'evolution_stage' => 0, 'description' => 'Une créature abyssale.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ ÉPIQUE (9 monstres) ============
      // Lignée 1 Épique : 3 évolutions
      ['id' => 106, 'name' => 'Tsunamin', 'id_rarity' => 4, 'id_type' => 3, 'attack_power' => 101, 'health_points' => 111, 'evolution_stage' => 0, 'description' => 'Une vague destructrice naissante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 107, 'name' => 'Tsunamis', 'id_rarity' => 4, 'id_type' => 3, 'attack_power' => 116, 'health_points' => 126, 'evolution_stage' => 1, 'description' => 'Une force océanique dévastatrice.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 108, 'name' => 'Tsunamoctis', 'id_rarity' => 4, 'id_type' => 3, 'attack_power' => 131, 'health_points' => 141, 'evolution_stage' => 2, 'description' => 'Le raz-de-marée ultime.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Épique : 2 évolutions
      ['id' => 109, 'name' => 'Léviathan', 'id_rarity' => 4, 'id_type' => 3, 'attack_power' => 106, 'health_points' => 116, 'evolution_stage' => 0, 'description' => 'Le monstre abyssal légendaire.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 110, 'name' => 'Léviathon Rex', 'id_rarity' => 4, 'id_type' => 3, 'attack_power' => 121, 'health_points' => 131, 'evolution_stage' => 1, 'description' => 'Le roi des léviathans.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Épique : 2 évolutions
      ['id' => 111, 'name' => 'Glacialis', 'id_rarity' => 4, 'id_type' => 3, 'attack_power' => 103, 'health_points' => 113, 'evolution_stage' => 0, 'description' => 'Un esprit de glace.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 112, 'name' => 'Glaciaron', 'id_rarity' => 4, 'id_type' => 3, 'attack_power' => 118, 'health_points' => 128, 'evolution_stage' => 1, 'description' => 'Le titan de glace.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Épique : sans évolution
      ['id' => 113, 'name' => 'Néreidis', 'id_rarity' => 4, 'id_type' => 3, 'attack_power' => 109, 'health_points' => 119, 'evolution_stage' => 0, 'description' => 'La néréide protectrice.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Épique : sans évolution
      ['id' => 114, 'name' => 'Océanis', 'id_rarity' => 4, 'id_type' => 3, 'attack_power' => 111, 'health_points' => 121, 'evolution_stage' => 0, 'description' => 'L\'incarnation de l\'océan.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ LÉGENDAIRES (2 monstres) ============
      ['id' => 115, 'name' => 'Poséidonis', 'id_rarity' => 5, 'id_type' => 3, 'attack_power' => 159, 'health_points' => 183, 'evolution_stage' => 0, 'description' => 'Le souverain des mers.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 116, 'name' => 'Kraken Prime', 'id_rarity' => 5, 'id_type' => 3, 'attack_power' => 154, 'health_points' => 191, 'evolution_stage' => 0, 'description' => 'La bête tentaculaire légendaire.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ MYTHIQUE (1 monstre) ============
      ['id' => 117, 'name' => 'Aqua Infinitus', 'id_rarity' => 6, 'id_type' => 3, 'attack_power' => 199, 'health_points' => 223, 'evolution_stage' => 0, 'description' => 'Le dieu primordial de l\'eau.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
    ];

    $builder = $this->db->table('monster');

    foreach ($monsters as $monster) {
      $builder->insert($monster);
    }
  }
}
