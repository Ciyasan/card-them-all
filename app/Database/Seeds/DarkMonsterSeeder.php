<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DarkMonsterSeeder extends Seeder
{
  public function run(): void
  {
    $monsters = [
      // ============ RARETÉ COMMUN (9 monstres) ============
      // Lignée 1 Commun : 3 évolutions
      ['id' => 196, 'name' => 'Ombrelin', 'id_rarity' => 1, 'id_type' => 6, 'attack_power' => 22, 'health_points' => 30, 'evolution_stage' => 0, 'description' => 'Une petite ombre mouvante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 197, 'name' => 'Ombrius', 'id_rarity' => 1, 'id_type' => 6, 'attack_power' => 37, 'health_points' => 45, 'evolution_stage' => 1, 'description' => 'Une ombre plus dense.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 198, 'name' => 'Ombradros', 'id_rarity' => 1, 'id_type' => 6, 'attack_power' => 52, 'health_points' => 60, 'evolution_stage' => 2, 'description' => 'Un être d\'ombre pure.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Commun : 2 évolutions
      ['id' => 199, 'name' => 'Noctis', 'id_rarity' => 1, 'id_type' => 6, 'attack_power' => 19, 'health_points' => 31, 'evolution_stage' => 0, 'description' => 'Un fragment de nuit.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 200, 'name' => 'Nocturus', 'id_rarity' => 1, 'id_type' => 6, 'attack_power' => 34, 'health_points' => 46, 'evolution_stage' => 1, 'description' => 'Une créature nocturne.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Commun : 2 évolutions
      ['id' => 201, 'name' => 'Crépuscule', 'id_rarity' => 1, 'id_type' => 6, 'attack_power' => 21, 'health_points' => 29, 'evolution_stage' => 0, 'description' => 'Un esprit du crépuscule.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 202, 'name' => 'Crépusculor', 'id_rarity' => 1, 'id_type' => 6, 'attack_power' => 36, 'health_points' => 44, 'evolution_stage' => 1, 'description' => 'Le gardien du crépuscule.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Commun : sans évolution
      ['id' => 203, 'name' => 'Fantômin', 'id_rarity' => 1, 'id_type' => 6, 'attack_power' => 17, 'health_points' => 27, 'evolution_stage' => 0, 'description' => 'Un petit fantôme timide.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Commun : sans évolution
      ['id' => 204, 'name' => 'Ténébrix', 'id_rarity' => 1, 'id_type' => 6, 'attack_power' => 18, 'health_points' => 28, 'evolution_stage' => 0, 'description' => 'Une petite ténèbre.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ PEU COMMUN (9 monstres) ============
      // Lignée 1 Peu commun : 3 évolutions
      ['id' => 205, 'name' => 'Spectris', 'id_rarity' => 2, 'id_type' => 6, 'attack_power' => 43, 'health_points' => 51, 'evolution_stage' => 0, 'description' => 'Un spectre errant.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 206, 'name' => 'Spectralis', 'id_rarity' => 2, 'id_type' => 6, 'attack_power' => 58, 'health_points' => 66, 'evolution_stage' => 1, 'description' => 'Un spectre vengeur.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 207, 'name' => 'Spectradros', 'id_rarity' => 2, 'id_type' => 6, 'attack_power' => 73, 'health_points' => 81, 'evolution_stage' => 2, 'description' => 'Le roi des spectres.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Peu commun : 2 évolutions
      ['id' => 208, 'name' => 'Ébénix', 'id_rarity' => 2, 'id_type' => 6, 'attack_power' => 41, 'health_points' => 53, 'evolution_stage' => 0, 'description' => 'Une essence d\'ébène.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 209, 'name' => 'Ébenor', 'id_rarity' => 2, 'id_type' => 6, 'attack_power' => 56, 'health_points' => 68, 'evolution_stage' => 1, 'description' => 'L\'obscurité d\'ébène.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Peu commun : 2 évolutions
      ['id' => 210, 'name' => 'Vambrelin', 'id_rarity' => 2, 'id_type' => 6, 'attack_power' => 45, 'health_points' => 49, 'evolution_stage' => 0, 'description' => 'Un petit vampire.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 211, 'name' => 'Vampyrus', 'id_rarity' => 2, 'id_type' => 6, 'attack_power' => 60, 'health_points' => 64, 'evolution_stage' => 1, 'description' => 'Un vampire assoiffé.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Peu commun : sans évolution
      ['id' => 212, 'name' => 'Corbelin', 'id_rarity' => 2, 'id_type' => 6, 'attack_power' => 42, 'health_points' => 54, 'evolution_stage' => 0, 'description' => 'Un corbeau de mauvais augure.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Peu commun : sans évolution
      ['id' => 213, 'name' => 'Obscuris', 'id_rarity' => 2, 'id_type' => 6, 'attack_power' => 44, 'health_points' => 52, 'evolution_stage' => 0, 'description' => 'Une obscurité vivante.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ RARE (9 monstres) ============
      // Lignée 1 Rare : 3 évolutions
      ['id' => 214, 'name' => 'Ténébros', 'id_rarity' => 3, 'id_type' => 6, 'attack_power' => 69, 'health_points' => 77, 'evolution_stage' => 0, 'description' => 'Un démon des ténèbres.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 215, 'name' => 'Ténébrax', 'id_rarity' => 3, 'id_type' => 6, 'attack_power' => 84, 'health_points' => 92, 'evolution_stage' => 1, 'description' => 'Le seigneur des ténèbres.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 216, 'name' => 'Ténébragon', 'id_rarity' => 3, 'id_type' => 6, 'attack_power' => 99, 'health_points' => 107, 'evolution_stage' => 2, 'description' => 'Le dragon des ténèbres.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Rare : 2 évolutions
      ['id' => 217, 'name' => 'Lupombryx', 'id_rarity' => 3, 'id_type' => 6, 'attack_power' => 72, 'health_points' => 80, 'evolution_stage' => 0, 'description' => 'Un loup des ombres.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 218, 'name' => 'Lupoctis', 'id_rarity' => 3, 'id_type' => 6, 'attack_power' => 87, 'health_points' => 95, 'evolution_stage' => 1, 'description' => 'Le loup alpha noir.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Rare : 2 évolutions
      ['id' => 219, 'name' => 'Pantherix', 'id_rarity' => 3, 'id_type' => 6, 'attack_power' => 70, 'health_points' => 78, 'evolution_stage' => 0, 'description' => 'Une panthère noire féline.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 220, 'name' => 'Pantheroctis', 'id_rarity' => 3, 'id_type' => 6, 'attack_power' => 85, 'health_points' => 93, 'evolution_stage' => 1, 'description' => 'La panthère des ténèbres.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Rare : sans évolution
      ['id' => 221, 'name' => 'Démonis', 'id_rarity' => 3, 'id_type' => 6, 'attack_power' => 75, 'health_points' => 83, 'evolution_stage' => 0, 'description' => 'Un démon mineur.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Rare : sans évolution
      ['id' => 222, 'name' => 'Nyctalope', 'id_rarity' => 3, 'id_type' => 6, 'attack_power' => 73, 'health_points' => 85, 'evolution_stage' => 0, 'description' => 'Une bête nocturne.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ RARETÉ ÉPIQUE (9 monstres) ============
      // Lignée 1 Épique : 3 évolutions
      ['id' => 223, 'name' => 'Hadès', 'id_rarity' => 4, 'id_type' => 6, 'attack_power' => 104, 'health_points' => 112, 'evolution_stage' => 0, 'description' => 'Le gardien des enfers.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 224, 'name' => 'Hadéron', 'id_rarity' => 4, 'id_type' => 6, 'attack_power' => 119, 'health_points' => 127, 'evolution_stage' => 1, 'description' => 'Le seigneur des enfers.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 225, 'name' => 'Hadéros Rex', 'id_rarity' => 4, 'id_type' => 6, 'attack_power' => 134, 'health_points' => 142, 'evolution_stage' => 2, 'description' => 'Le roi des enfers.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 2 Épique : 2 évolutions
      ['id' => 226, 'name' => 'Vampirius', 'id_rarity' => 4, 'id_type' => 6, 'attack_power' => 108, 'health_points' => 116, 'evolution_stage' => 0, 'description' => 'Un vampire ancestral.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 227, 'name' => 'Vampirius Rex', 'id_rarity' => 4, 'id_type' => 6, 'attack_power' => 123, 'health_points' => 131, 'evolution_stage' => 1, 'description' => 'Le comte vampire suprême.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 3 Épique : 2 évolutions
      ['id' => 228, 'name' => 'Démonor', 'id_rarity' => 4, 'id_type' => 6, 'attack_power' => 106, 'health_points' => 114, 'evolution_stage' => 0, 'description' => 'Un archidémon.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 229, 'name' => 'Démogorgon', 'id_rarity' => 4, 'id_type' => 6, 'attack_power' => 121, 'health_points' => 129, 'evolution_stage' => 1, 'description' => 'Le prince des démons.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 4 Épique : sans évolution
      ['id' => 230, 'name' => 'Nécrosis', 'id_rarity' => 4, 'id_type' => 6, 'attack_power' => 111, 'health_points' => 119, 'evolution_stage' => 0, 'description' => 'La mort incarnée.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // Lignée 5 Épique : sans évolution
      ['id' => 231, 'name' => 'Voidus', 'id_rarity' => 4, 'id_type' => 6, 'attack_power' => 109, 'health_points' => 121, 'evolution_stage' => 0, 'description' => 'Le vide incarné.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ LÉGENDAIRES (2 monstres) ============
      ['id' => 232, 'name' => 'Érèbe Prime', 'id_rarity' => 5, 'id_type' => 6, 'attack_power' => 163, 'health_points' => 179, 'evolution_stage' => 0, 'description' => 'L\'incarnation des ténèbres primordiales.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],
      ['id' => 233, 'name' => 'Lucifer', 'id_rarity' => 5, 'id_type' => 6, 'attack_power' => 156, 'health_points' => 188, 'evolution_stage' => 0, 'description' => 'L\'ange déchu, porteur de lumière devenu ténèbres.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')],

      // ============ MYTHIQUE (1 monstre) ============
      ['id' => 234, 'name' => 'Nox Aeterna', 'id_rarity' => 6, 'id_type' => 6, 'attack_power' => 202, 'health_points' => 221, 'evolution_stage' => 0, 'description' => 'La nuit éternelle, l\'ombre qui existait avant la lumière.', 'created_at' => date('Y-m-d H:i:s'), 'updated_at' => date('Y-m-d H:i:s')]
    ];

    $builder = $this->db->table('monster');

    foreach ($monsters as $monster) {
      $builder->insert($monster);
    }
  }
}
