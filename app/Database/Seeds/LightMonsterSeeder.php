<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class LightMonsterSeeder extends Seeder
{
  public function run(): void
  {
    $monsters = [
      // ============ RARETÉ COMMUN (9 monstres) ============
      // Lignée 1 Commun : 3 évolutions
      ['id' => 157, 'name' => 'Luciole', 'id_rarity' => 1, 'id_type' => 5, 'attack_power' => 23, 'health_points' => 29, 'evolution_stage' => 0, 'description' => 'Un petit insecte lumineux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 158, 'name' => 'Lumignon', 'id_rarity' => 1, 'id_type' => 5, 'attack_power' => 38, 'health_points' => 44, 'evolution_stage' => 1, 'description' => 'Une petite lumière vive.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 159, 'name' => 'Luminor', 'id_rarity' => 1, 'id_type' => 5, 'attack_power' => 53, 'health_points' => 59, 'evolution_stage' => 2, 'description' => 'Un être de lumière pure.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Commun : 2 évolutions
      ['id' => 160, 'name' => 'Moineaulux', 'id_rarity' => 1, 'id_type' => 5, 'attack_power' => 24, 'health_points' => 28, 'evolution_stage' => 0, 'description' => 'Un petit moineau lumineux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 161, 'name' => 'Passerlux', 'id_rarity' => 1, 'id_type' => 5, 'attack_power' => 39, 'health_points' => 43, 'evolution_stage' => 1, 'description' => 'Un oiseau radieux et rapide.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Commun : 2 évolutions
      ['id' => 162, 'name' => 'Gemmalux', 'id_rarity' => 1, 'id_type' => 5, 'attack_power' => 20, 'health_points' => 30, 'evolution_stage' => 0, 'description' => 'Une petite gemme brillante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 163, 'name' => 'Cristalor', 'id_rarity' => 1, 'id_type' => 5, 'attack_power' => 35, 'health_points' => 45, 'evolution_stage' => 1, 'description' => 'Un cristal doré étincelant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Commun : sans évolution
      ['id' => 164, 'name' => 'Chandelle', 'id_rarity' => 1, 'id_type' => 5, 'attack_power' => 19, 'health_points' => 25, 'evolution_stage' => 0, 'description' => 'Une bougie magique lumineuse.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Commun : sans évolution
      ['id' => 165, 'name' => 'Flambelin', 'id_rarity' => 1, 'id_type' => 5, 'attack_power' => 21, 'health_points' => 27, 'evolution_stage' => 0, 'description' => 'Une flamme lumineuse.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ PEU COMMUN (9 monstres) ============
      // Lignée 1 Peu commun : 3 évolutions
      ['id' => 166, 'name' => 'Aurorion', 'id_rarity' => 2, 'id_type' => 5, 'attack_power' => 44, 'health_points' => 50, 'evolution_stage' => 0, 'description' => 'Un esprit d\'aurore boréale.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 167, 'name' => 'Auroralis', 'id_rarity' => 2, 'id_type' => 5, 'attack_power' => 59, 'health_points' => 65, 'evolution_stage' => 1, 'description' => 'Une aurore éclatante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 168, 'name' => 'Auroradros', 'id_rarity' => 2, 'id_type' => 5, 'attack_power' => 74, 'health_points' => 80, 'evolution_stage' => 2, 'description' => 'Le maître des aurores.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Peu commun : 2 évolutions
      ['id' => 169, 'name' => 'Licornelin', 'id_rarity' => 2, 'id_type' => 5, 'attack_power' => 46, 'health_points' => 52, 'evolution_stage' => 0, 'description' => 'Un poulain licorne lumineux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 170, 'name' => 'Licornor', 'id_rarity' => 2, 'id_type' => 5, 'attack_power' => 61, 'health_points' => 67, 'evolution_stage' => 1, 'description' => 'Une licorne majestueuse rayonnante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Peu commun : 2 évolutions
      ['id' => 171, 'name' => 'Médusélia', 'id_rarity' => 2, 'id_type' => 5, 'attack_power' => 42, 'health_points' => 54, 'evolution_stage' => 0, 'description' => 'Une méduse bioluminescente.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 172, 'name' => 'Médusalux', 'id_rarity' => 2, 'id_type' => 5, 'attack_power' => 57, 'health_points' => 69, 'evolution_stage' => 1, 'description' => 'Une méduse royale rayonnante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Peu commun : sans évolution
      ['id' => 173, 'name' => 'Cervix', 'id_rarity' => 2, 'id_type' => 5, 'attack_power' => 47, 'health_points' => 53, 'evolution_stage' => 0, 'description' => 'Un cerf blanc lumineux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Peu commun : sans évolution
      ['id' => 174, 'name' => 'Mirolia', 'id_rarity' => 2, 'id_type' => 5, 'attack_power' => 45, 'health_points' => 51, 'evolution_stage' => 0, 'description' => 'Un miroir magique réfléchissant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ RARE (9 monstres) ============
      // Lignée 1 Rare : 3 évolutions
      ['id' => 175, 'name' => 'Colibryx', 'id_rarity' => 3, 'id_type' => 5, 'attack_power' => 71, 'health_points' => 75, 'evolution_stage' => 0, 'description' => 'Un colibri lumineux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 176, 'name' => 'Cygnalix', 'id_rarity' => 3, 'id_type' => 5, 'attack_power' => 86, 'health_points' => 90, 'evolution_stage' => 1, 'description' => 'Un cygne de lumière.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 177, 'name' => 'Phénixlux', 'id_rarity' => 3, 'id_type' => 5, 'attack_power' => 101, 'health_points' => 105, 'evolution_stage' => 2, 'description' => 'Un phénix de lumière pure.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Rare : 2 évolutions
      ['id' => 178, 'name' => 'Fauconlux', 'id_rarity' => 3, 'id_type' => 5, 'attack_power' => 75, 'health_points' => 79, 'evolution_stage' => 0, 'description' => 'Un faucon lumineux rapide.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 179, 'name' => 'Aquilux', 'id_rarity' => 3, 'id_type' => 5, 'attack_power' => 90, 'health_points' => 94, 'evolution_stage' => 1, 'description' => 'Un aigle doré majestueux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Rare : 2 évolutions
      ['id' => 180, 'name' => 'Prisma', 'id_rarity' => 3, 'id_type' => 5, 'attack_power' => 68, 'health_points' => 82, 'evolution_stage' => 0, 'description' => 'Un cristal de lumière.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 181, 'name' => 'Prismalis', 'id_rarity' => 3, 'id_type' => 5, 'attack_power' => 83, 'health_points' => 97, 'evolution_stage' => 1, 'description' => 'Un arc-en-ciel vivant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Rare : sans évolution
      ['id' => 182, 'name' => 'Papillux', 'id_rarity' => 3, 'id_type' => 5, 'attack_power' => 77, 'health_points' => 83, 'evolution_stage' => 0, 'description' => 'Un papillon lumineux.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Rare : sans évolution
      ['id' => 183, 'name' => 'Lucila', 'id_rarity' => 3, 'id_type' => 5, 'attack_power' => 79, 'health_points' => 85, 'evolution_stage' => 0, 'description' => 'Une luciole dorée.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ ÉPIQUE (9 monstres) ============
      // Lignée 1 Épique : 3 évolutions
      ['id' => 184, 'name' => 'Séraphin', 'id_rarity' => 4, 'id_type' => 5, 'attack_power' => 105, 'health_points' => 109, 'evolution_stage' => 0, 'description' => 'Un séraphin aux ailes dorées.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 185, 'name' => 'Séraphion', 'id_rarity' => 4, 'id_type' => 5, 'attack_power' => 120, 'health_points' => 124, 'evolution_stage' => 1, 'description' => 'Le séraphin gardien.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 186, 'name' => 'Séraphoctis', 'id_rarity' => 4, 'id_type' => 5, 'attack_power' => 135, 'health_points' => 139, 'evolution_stage' => 2, 'description' => 'Le séraphin suprême.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Épique : 2 évolutions
      ['id' => 187, 'name' => 'Prismatix', 'id_rarity' => 4, 'id_type' => 5, 'attack_power' => 109, 'health_points' => 115, 'evolution_stage' => 0, 'description' => 'Un cristal réfractant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 188, 'name' => 'Prismadros', 'id_rarity' => 4, 'id_type' => 5, 'attack_power' => 124, 'health_points' => 130, 'evolution_stage' => 1, 'description' => 'Le titan cristallin.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Épique : 2 évolutions
      ['id' => 189, 'name' => 'Flambleu', 'id_rarity' => 4, 'id_type' => 5, 'attack_power' => 107, 'health_points' => 117, 'evolution_stage' => 0, 'description' => 'Une flamme de lumière blanche.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 190, 'name' => 'Flambelis', 'id_rarity' => 4, 'id_type' => 5, 'attack_power' => 122, 'health_points' => 132, 'evolution_stage' => 1, 'description' => 'Le feu sacré.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Épique : sans évolution
      ['id' => 191, 'name' => 'Licornoctis', 'id_rarity' => 4, 'id_type' => 5, 'attack_power' => 113, 'health_points' => 119, 'evolution_stage' => 0, 'description' => 'La licorne divine légendaire.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Épique : sans évolution
      ['id' => 192, 'name' => 'Dracolux', 'id_rarity' => 4, 'id_type' => 5, 'attack_power' => 115, 'health_points' => 121, 'evolution_stage' => 0, 'description' => 'Un dragon de lumière pure.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ LÉGENDAIRES (2 monstres) ============
      ['id' => 193, 'name' => 'Apollyon', 'id_rarity' => 5, 'id_type' => 5, 'attack_power' => 165, 'health_points' => 178, 'evolution_stage' => 0, 'description' => 'L\'incarnation de la lumière du jour.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 194, 'name' => 'Stella Divine', 'id_rarity' => 5, 'id_type' => 5, 'attack_power' => 161, 'health_points' => 187, 'evolution_stage' => 0, 'description' => 'L\'étoile divine.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ MYTHIQUE (1 monstre) ============
      ['id' => 195, 'name' => 'Lux Aeterna', 'id_rarity' => 6, 'id_type' => 5, 'attack_power' => 205, 'health_points' => 218, 'evolution_stage' => 0, 'description' => 'La lumière éternelle originelle.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
    ];

    $builder = $this->db->table('monster');

    foreach ($monsters as $monster) {
      $builder->insert($monster);
    }
  }
}
