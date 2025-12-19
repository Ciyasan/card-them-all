<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class FireMonsterSeeder extends Seeder
{
  public function run(): void
  {
    $monsters = [
      // ============ RARETÉ COMMUN (9 monstres) ============
      // Lignée 1 Commun : 3 évolutions (stade 0, 1, 2)
      ['id' => 1, 'name' => 'Flammèche', 'id_rarity' => 1, 'id_type' => 1, 'attack_power' => 20, 'health_points' => 30, 'evolution_stage' => 0, 'description' => 'Une petite flamme timide.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 2, 'name' => 'Flambard', 'id_rarity' => 1, 'id_type' => 1, 'attack_power' => 35, 'health_points' => 45, 'evolution_stage' => 1, 'description' => 'Une flamme plus vive et audacieuse.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 3, 'name' => 'Brasibus', 'id_rarity' => 1, 'id_type' => 1, 'attack_power' => 50, 'health_points' => 60, 'evolution_stage' => 2, 'description' => 'Un brasier intense et incontrôlable.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Commun : 2 évolutions (stade 0, 1)
      ['id' => 4, 'name' => 'Félixus', 'id_rarity' => 1, 'id_type' => 1, 'attack_power' => 18, 'health_points' => 32, 'evolution_stage' => 0, 'description' => 'Un chaton de feu espiègle.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 5, 'name' => 'Pyrofélis', 'id_rarity' => 1, 'id_type' => 1, 'attack_power' => 33, 'health_points' => 47, 'evolution_stage' => 1, 'description' => 'Un chat de feu élégant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Commun : 2 évolutions (stade 0, 1)
      ['id' => 6, 'name' => 'Lanterneau', 'id_rarity' => 1, 'id_type' => 1, 'attack_power' => 22, 'health_points' => 28, 'evolution_stage' => 0, 'description' => 'Une petite lanterne de feu.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 7, 'name' => 'Lustrier', 'id_rarity' => 1, 'id_type' => 1, 'attack_power' => 37, 'health_points' => 43, 'evolution_stage' => 1, 'description' => 'Un lustre majestueux enflammé.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Commun : sans évolution
      ['id' => 8, 'name' => 'Briquet', 'id_rarity' => 1, 'id_type' => 1, 'attack_power' => 15, 'health_points' => 25, 'evolution_stage' => 0, 'description' => 'Un simple briquet animé.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Commun : sans évolution
      ['id' => 9, 'name' => 'Chandelle', 'id_rarity' => 1, 'id_type' => 1, 'attack_power' => 17, 'health_points' => 27, 'evolution_stage' => 0, 'description' => 'Une bougie vivante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ PEU COMMUN (9 monstres) ============
      // Lignée 1 Peu commun : 3 évolutions
      ['id' => 10, 'name' => 'Pyrotin', 'id_rarity' => 2, 'id_type' => 1, 'attack_power' => 40, 'health_points' => 50, 'evolution_stage' => 0, 'description' => 'Un petit dragon de feu.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 11, 'name' => 'Pyrodactyle', 'id_rarity' => 2, 'id_type' => 1, 'attack_power' => 55, 'health_points' => 65, 'evolution_stage' => 1, 'description' => 'Un dragon enflammé.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 12, 'name' => 'Pyrodon', 'id_rarity' => 2, 'id_type' => 1, 'attack_power' => 70, 'health_points' => 80, 'evolution_stage' => 2, 'description' => 'Un grand dragon cracheur de feu.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Peu commun : 2 évolutions
      ['id' => 13, 'name' => 'Embraseur', 'id_rarity' => 2, 'id_type' => 1, 'attack_power' => 42, 'health_points' => 52, 'evolution_stage' => 0, 'description' => 'Un feu de camp vivant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 14, 'name' => 'Incendius', 'id_rarity' => 2, 'id_type' => 1, 'attack_power' => 57, 'health_points' => 67, 'evolution_stage' => 1, 'description' => 'Un incendie dévastateur.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Peu commun : 2 évolutions
      ['id' => 15, 'name' => 'Salamini', 'id_rarity' => 2, 'id_type' => 1, 'attack_power' => 38, 'health_points' => 48, 'evolution_stage' => 0, 'description' => 'Une petite salamandre de feu.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 16, 'name' => 'Salamandrus', 'id_rarity' => 2, 'id_type' => 1, 'attack_power' => 53, 'health_points' => 63, 'evolution_stage' => 1, 'description' => 'Une salamandre enflammée.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Peu commun : sans évolution
      ['id' => 17, 'name' => 'Torchon', 'id_rarity' => 2, 'id_type' => 1, 'attack_power' => 45, 'health_points' => 55, 'evolution_stage' => 0, 'description' => 'Une torche enflammée.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Peu commun : sans évolution
      ['id' => 18, 'name' => 'Avixus', 'id_rarity' => 2, 'id_type' => 1, 'attack_power' => 41, 'health_points' => 51, 'evolution_stage' => 0, 'description' => 'Un oiseau de feu vif.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ RARE (9 monstres) ============
      // Lignée 1 Rare : 3 évolutions
      ['id' => 19, 'name' => 'Vulpyro', 'id_rarity' => 3, 'id_type' => 1, 'attack_power' => 65, 'health_points' => 75, 'evolution_stage' => 0, 'description' => 'Un jeune renard de feu.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 20, 'name' => 'Kitsunox', 'id_rarity' => 3, 'id_type' => 1, 'attack_power' => 80, 'health_points' => 90, 'evolution_stage' => 1, 'description' => 'Un renard à trois queues de feu.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 21, 'name' => 'Kyuubis', 'id_rarity' => 3, 'id_type' => 1, 'attack_power' => 95, 'health_points' => 105, 'evolution_stage' => 2, 'description' => 'Le renard légendaire à neuf queues.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Rare : 2 évolutions
      ['id' => 22, 'name' => 'Scaraflam', 'id_rarity' => 3, 'id_type' => 1, 'attack_power' => 70, 'health_points' => 80, 'evolution_stage' => 0, 'description' => 'Un scarabée de lave.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 23, 'name' => 'Titanscarab', 'id_rarity' => 3, 'id_type' => 1, 'attack_power' => 85, 'health_points' => 95, 'evolution_stage' => 1, 'description' => 'Un titan scarabée de feu.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Rare : 2 évolutions
      ['id' => 24, 'name' => 'Cindéra', 'id_rarity' => 3, 'id_type' => 1, 'attack_power' => 68, 'health_points' => 78, 'evolution_stage' => 0, 'description' => 'Un amas de cendres ardentes.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 25, 'name' => 'Cindragon', 'id_rarity' => 3, 'id_type' => 1, 'attack_power' => 83, 'health_points' => 93, 'evolution_stage' => 1, 'description' => 'Un dragon de cendres.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Rare : sans évolution
      ['id' => 26, 'name' => 'Météorus', 'id_rarity' => 3, 'id_type' => 1, 'attack_power' => 72, 'health_points' => 82, 'evolution_stage' => 0, 'description' => 'Une météorite enflammée vivante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Rare : sans évolution
      ['id' => 27, 'name' => 'Pyralis', 'id_rarity' => 3, 'id_type' => 1, 'attack_power' => 74, 'health_points' => 84, 'evolution_stage' => 0, 'description' => 'Un esprit pyromancie.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ ÉPIQUE (9 monstres) ============
      // Lignée 1 Épique : 3 évolutions
      ['id' => 28, 'name' => 'Serpentis', 'id_rarity' => 4, 'id_type' => 1, 'attack_power' => 100, 'health_points' => 110, 'evolution_stage' => 0, 'description' => 'Un serpent de feu sinueux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 29, 'name' => 'Basiliscus', 'id_rarity' => 4, 'id_type' => 1, 'attack_power' => 115, 'health_points' => 125, 'evolution_stage' => 1, 'description' => 'Un basilic de feu royal.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 30, 'name' => 'Hydraflame', 'id_rarity' => 4, 'id_type' => 1, 'attack_power' => 130, 'health_points' => 140, 'evolution_stage' => 2, 'description' => 'L\'hydre de feu à trois têtes.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Épique : 2 évolutions
      ['id' => 31, 'name' => 'Cavalier', 'id_rarity' => 4, 'id_type' => 1, 'attack_power' => 105, 'health_points' => 115, 'evolution_stage' => 0, 'description' => 'Un jeune cheval de feu.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 32, 'name' => 'Pégase', 'id_rarity' => 4, 'id_type' => 1, 'attack_power' => 120, 'health_points' => 130, 'evolution_stage' => 1, 'description' => 'Un cheval ailé de feu.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Épique : 2 évolutions
      ['id' => 33, 'name' => 'Flaméon', 'id_rarity' => 4, 'id_type' => 1, 'attack_power' => 102, 'health_points' => 112, 'evolution_stage' => 0, 'description' => 'Un lionceau de feu courageux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 34, 'name' => 'Flaméos Rex', 'id_rarity' => 4, 'id_type' => 1, 'attack_power' => 117, 'health_points' => 127, 'evolution_stage' => 1, 'description' => 'Le roi des lions de feu.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Épique : sans évolution
      ['id' => 35, 'name' => 'Pyroclaste', 'id_rarity' => 4, 'id_type' => 1, 'attack_power' => 108, 'health_points' => 118, 'evolution_stage' => 0, 'description' => 'Né des éruptions volcaniques.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Épique : sans évolution
      ['id' => 36, 'name' => 'Blazior', 'id_rarity' => 4, 'id_type' => 1, 'attack_power' => 110, 'health_points' => 120, 'evolution_stage' => 0, 'description' => 'Une tempête de feu vivante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ LÉGENDAIRES (2 monstres) ============
      ['id' => 37, 'name' => 'Solaris', 'id_rarity' => 5, 'id_type' => 1, 'attack_power' => 160, 'health_points' => 180, 'evolution_stage' => 0, 'description' => 'L\'incarnation du soleil.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 38, 'name' => 'Phénixis', 'id_rarity' => 5, 'id_type' => 1, 'attack_power' => 155, 'health_points' => 190, 'evolution_stage' => 0, 'description' => 'Le phénix légendaire.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ MYTHIQUE (1 monstre) ============
      ['id' => 39, 'name' => 'Ignis Ultima', 'id_rarity' => 6, 'id_type' => 1, 'attack_power' => 200, 'health_points' => 220, 'evolution_stage' => 0, 'description' => 'Le dieu ancestral du feu.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
    ];

    $builder = $this->db->table('monster');

    foreach ($monsters as $monster) {
      $builder->insert($monster);
    }
  }
}
