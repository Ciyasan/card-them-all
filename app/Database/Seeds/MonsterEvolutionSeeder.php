<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MonsterEvolutionSeeder extends Seeder
{
  public function run(): void
  {
    $evolutions = [];

    // ============ TYPE FEU (IDs 1-39) ============
    // Commun - Lignée 1 (3 évolutions)
    $evolutions[] = ['id_unevolved_monster' => 1, 'id_evolved_monster' => 2, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 2, 'id_evolved_monster' => 3, 'required_quantity' => 5];
    // Commun - Lignée 2 (2 évolutions)
    $evolutions[] = ['id_unevolved_monster' => 4, 'id_evolved_monster' => 5, 'required_quantity' => 5];
    // Commun - Lignée 3 (2 évolutions)
    $evolutions[] = ['id_unevolved_monster' => 6, 'id_evolved_monster' => 7, 'required_quantity' => 5];

    // Peu commun - Lignée 1 (3 évolutions)
    $evolutions[] = ['id_unevolved_monster' => 10, 'id_evolved_monster' => 11, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 11, 'id_evolved_monster' => 12, 'required_quantity' => 5];
    // Peu commun - Lignée 2 (2 évolutions)
    $evolutions[] = ['id_unevolved_monster' => 13, 'id_evolved_monster' => 14, 'required_quantity' => 5];
    // Peu commun - Lignée 3 (2 évolutions)
    $evolutions[] = ['id_unevolved_monster' => 15, 'id_evolved_monster' => 16, 'required_quantity' => 5];

    // Rare - Lignée 1 (3 évolutions)
    $evolutions[] = ['id_unevolved_monster' => 19, 'id_evolved_monster' => 20, 'required_quantity' => 10];
    $evolutions[] = ['id_unevolved_monster' => 20, 'id_evolved_monster' => 21, 'required_quantity' => 10];
    // Rare - Lignée 2 (2 évolutions)
    $evolutions[] = ['id_unevolved_monster' => 22, 'id_evolved_monster' => 23, 'required_quantity' => 10];
    // Rare - Lignée 3 (2 évolutions)
    $evolutions[] = ['id_unevolved_monster' => 24, 'id_evolved_monster' => 25, 'required_quantity' => 10];

    // Épique - Lignée 1 (3 évolutions)
    $evolutions[] = ['id_unevolved_monster' => 28, 'id_evolved_monster' => 29, 'required_quantity' => 15];
    $evolutions[] = ['id_unevolved_monster' => 29, 'id_evolved_monster' => 30, 'required_quantity' => 15];
    // Épique - Lignée 2 (2 évolutions)
    $evolutions[] = ['id_unevolved_monster' => 31, 'id_evolved_monster' => 32, 'required_quantity' => 15];
    // Épique - Lignée 3 (2 évolutions)
    $evolutions[] = ['id_unevolved_monster' => 33, 'id_evolved_monster' => 34, 'required_quantity' => 15];

    // ============ TYPE PLANTE (IDs 40-78) ============
    // Commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 40, 'id_evolved_monster' => 41, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 41, 'id_evolved_monster' => 42, 'required_quantity' => 5];
    // Commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 43, 'id_evolved_monster' => 44, 'required_quantity' => 5];
    // Commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 45, 'id_evolved_monster' => 46, 'required_quantity' => 5];

    // Peu commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 49, 'id_evolved_monster' => 50, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 50, 'id_evolved_monster' => 51, 'required_quantity' => 5];
    // Peu commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 52, 'id_evolved_monster' => 53, 'required_quantity' => 5];
    // Peu commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 54, 'id_evolved_monster' => 55, 'required_quantity' => 5];

    // Rare - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 58, 'id_evolved_monster' => 59, 'required_quantity' => 10];
    $evolutions[] = ['id_unevolved_monster' => 59, 'id_evolved_monster' => 60, 'required_quantity' => 10];
    // Rare - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 61, 'id_evolved_monster' => 62, 'required_quantity' => 10];
    // Rare - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 63, 'id_evolved_monster' => 64, 'required_quantity' => 10];

    // Épique - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 67, 'id_evolved_monster' => 68, 'required_quantity' => 15];
    $evolutions[] = ['id_unevolved_monster' => 68, 'id_evolved_monster' => 69, 'required_quantity' => 15];
    // Épique - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 70, 'id_evolved_monster' => 71, 'required_quantity' => 15];
    // Épique - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 72, 'id_evolved_monster' => 73, 'required_quantity' => 15];

    // ============ TYPE EAU (IDs 79-117) ============
    // Commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 79, 'id_evolved_monster' => 80, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 80, 'id_evolved_monster' => 81, 'required_quantity' => 5];
    // Commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 82, 'id_evolved_monster' => 83, 'required_quantity' => 5];
    // Commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 84, 'id_evolved_monster' => 85, 'required_quantity' => 5];

    // Peu commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 88, 'id_evolved_monster' => 89, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 89, 'id_evolved_monster' => 90, 'required_quantity' => 5];
    // Peu commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 91, 'id_evolved_monster' => 92, 'required_quantity' => 5];
    // Peu commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 93, 'id_evolved_monster' => 94, 'required_quantity' => 5];

    // Rare - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 97, 'id_evolved_monster' => 98, 'required_quantity' => 10];
    $evolutions[] = ['id_unevolved_monster' => 98, 'id_evolved_monster' => 99, 'required_quantity' => 10];
    // Rare - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 100, 'id_evolved_monster' => 101, 'required_quantity' => 10];
    // Rare - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 102, 'id_evolved_monster' => 103, 'required_quantity' => 10];

    // Épique - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 106, 'id_evolved_monster' => 107, 'required_quantity' => 15];
    $evolutions[] = ['id_unevolved_monster' => 107, 'id_evolved_monster' => 108, 'required_quantity' => 15];
    // Épique - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 109, 'id_evolved_monster' => 110, 'required_quantity' => 15];
    // Épique - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 111, 'id_evolved_monster' => 112, 'required_quantity' => 15];

    // ============ TYPE NORMAL (IDs 118-156) ============
    // Commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 118, 'id_evolved_monster' => 119, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 119, 'id_evolved_monster' => 120, 'required_quantity' => 5];
    // Commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 121, 'id_evolved_monster' => 122, 'required_quantity' => 5];
    // Commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 123, 'id_evolved_monster' => 124, 'required_quantity' => 5];

    // Peu commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 127, 'id_evolved_monster' => 128, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 128, 'id_evolved_monster' => 129, 'required_quantity' => 5];
    // Peu commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 130, 'id_evolved_monster' => 131, 'required_quantity' => 5];
    // Peu commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 132, 'id_evolved_monster' => 133, 'required_quantity' => 5];

    // Rare - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 136, 'id_evolved_monster' => 137, 'required_quantity' => 10];
    $evolutions[] = ['id_unevolved_monster' => 137, 'id_evolved_monster' => 138, 'required_quantity' => 10];
    // Rare - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 139, 'id_evolved_monster' => 140, 'required_quantity' => 10];
    // Rare - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 141, 'id_evolved_monster' => 142, 'required_quantity' => 10];

    // Épique - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 145, 'id_evolved_monster' => 146, 'required_quantity' => 15];
    $evolutions[] = ['id_unevolved_monster' => 146, 'id_evolved_monster' => 147, 'required_quantity' => 15];
    // Épique - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 148, 'id_evolved_monster' => 149, 'required_quantity' => 15];
    // Épique - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 150, 'id_evolved_monster' => 151, 'required_quantity' => 15];

    // ============ TYPE LUMIÈRE (IDs 157-195) ============
    // Commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 157, 'id_evolved_monster' => 158, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 158, 'id_evolved_monster' => 159, 'required_quantity' => 5];
    // Commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 160, 'id_evolved_monster' => 161, 'required_quantity' => 5];
    // Commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 162, 'id_evolved_monster' => 163, 'required_quantity' => 5];

    // Peu commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 166, 'id_evolved_monster' => 167, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 167, 'id_evolved_monster' => 168, 'required_quantity' => 5];
    // Peu commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 169, 'id_evolved_monster' => 170, 'required_quantity' => 5];
    // Peu commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 171, 'id_evolved_monster' => 172, 'required_quantity' => 5];

    // Rare - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 175, 'id_evolved_monster' => 176, 'required_quantity' => 10];
    $evolutions[] = ['id_unevolved_monster' => 176, 'id_evolved_monster' => 177, 'required_quantity' => 10];
    // Rare - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 178, 'id_evolved_monster' => 179, 'required_quantity' => 10];
    // Rare - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 180, 'id_evolved_monster' => 181, 'required_quantity' => 10];

    // Épique - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 184, 'id_evolved_monster' => 185, 'required_quantity' => 15];
    $evolutions[] = ['id_unevolved_monster' => 185, 'id_evolved_monster' => 186, 'required_quantity' => 15];
    // Épique - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 187, 'id_evolved_monster' => 188, 'required_quantity' => 15];
    // Épique - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 189, 'id_evolved_monster' => 190, 'required_quantity' => 15];

    // ============ TYPE TÉNÈBRES (IDs 196-234) ============
    // Commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 196, 'id_evolved_monster' => 197, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 197, 'id_evolved_monster' => 198, 'required_quantity' => 5];
    // Commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 199, 'id_evolved_monster' => 200, 'required_quantity' => 5];
    // Commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 201, 'id_evolved_monster' => 202, 'required_quantity' => 5];

    // Peu commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 205, 'id_evolved_monster' => 206, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 206, 'id_evolved_monster' => 207, 'required_quantity' => 5];
    // Peu commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 208, 'id_evolved_monster' => 209, 'required_quantity' => 5];
    // Peu commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 210, 'id_evolved_monster' => 211, 'required_quantity' => 5];

    // Rare - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 214, 'id_evolved_monster' => 215, 'required_quantity' => 10];
    $evolutions[] = ['id_unevolved_monster' => 215, 'id_evolved_monster' => 216, 'required_quantity' => 10];
    // Rare - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 217, 'id_evolved_monster' => 218, 'required_quantity' => 10];
    // Rare - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 219, 'id_evolved_monster' => 220, 'required_quantity' => 10];

    // Épique - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 223, 'id_evolved_monster' => 224, 'required_quantity' => 15];
    $evolutions[] = ['id_unevolved_monster' => 224, 'id_evolved_monster' => 225, 'required_quantity' => 15];
    // Épique - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 226, 'id_evolved_monster' => 227, 'required_quantity' => 15];
    // Épique - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 228, 'id_evolved_monster' => 229, 'required_quantity' => 15];

    // ============ TYPE ÉLECTRIQUE (IDs 235-273) ============
    // Commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 235, 'id_evolved_monster' => 236, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 236, 'id_evolved_monster' => 237, 'required_quantity' => 5];
    // Commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 238, 'id_evolved_monster' => 239, 'required_quantity' => 5];
    // Commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 240, 'id_evolved_monster' => 241, 'required_quantity' => 5];

    // Peu commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 244, 'id_evolved_monster' => 245, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 245, 'id_evolved_monster' => 246, 'required_quantity' => 5];
    // Peu commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 247, 'id_evolved_monster' => 248, 'required_quantity' => 5];
    // Peu commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 249, 'id_evolved_monster' => 250, 'required_quantity' => 5];

    // Rare - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 253, 'id_evolved_monster' => 254, 'required_quantity' => 10];
    $evolutions[] = ['id_unevolved_monster' => 254, 'id_evolved_monster' => 255, 'required_quantity' => 10];
    // Rare - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 256, 'id_evolved_monster' => 257, 'required_quantity' => 10];
    // Rare - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 258, 'id_evolved_monster' => 259, 'required_quantity' => 10];

    // Épique - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 262, 'id_evolved_monster' => 263, 'required_quantity' => 15];
    $evolutions[] = ['id_unevolved_monster' => 263, 'id_evolved_monster' => 264, 'required_quantity' => 15];
    // Épique - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 265, 'id_evolved_monster' => 266, 'required_quantity' => 15];
    // Épique - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 267, 'id_evolved_monster' => 268, 'required_quantity' => 15];

    // ============ TYPE AIR (IDs 274-312) ============
    // Commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 274, 'id_evolved_monster' => 275, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 275, 'id_evolved_monster' => 276, 'required_quantity' => 5];
    // Commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 277, 'id_evolved_monster' => 278, 'required_quantity' => 5];
    // Commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 279, 'id_evolved_monster' => 280, 'required_quantity' => 5];

    // Peu commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 283, 'id_evolved_monster' => 284, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 284, 'id_evolved_monster' => 285, 'required_quantity' => 5];
    // Peu commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 286, 'id_evolved_monster' => 287, 'required_quantity' => 5];
    // Peu commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 288, 'id_evolved_monster' => 289, 'required_quantity' => 5];

    // Rare - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 292, 'id_evolved_monster' => 293, 'required_quantity' => 10];
    $evolutions[] = ['id_unevolved_monster' => 293, 'id_evolved_monster' => 294, 'required_quantity' => 10];
    // Rare - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 295, 'id_evolved_monster' => 296, 'required_quantity' => 10];
    // Rare - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 297, 'id_evolved_monster' => 298, 'required_quantity' => 10];

    // Épique - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 301, 'id_evolved_monster' => 302, 'required_quantity' => 15];
    $evolutions[] = ['id_unevolved_monster' => 302, 'id_evolved_monster' => 303, 'required_quantity' => 15];
    // Épique - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 304, 'id_evolved_monster' => 305, 'required_quantity' => 15];
    // Épique - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 306, 'id_evolved_monster' => 307, 'required_quantity' => 15];

    // ============ TYPE TERRE (IDs 313-351) ============
    // Commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 313, 'id_evolved_monster' => 314, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 314, 'id_evolved_monster' => 315, 'required_quantity' => 5];
    // Commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 316, 'id_evolved_monster' => 317, 'required_quantity' => 5];
    // Commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 318, 'id_evolved_monster' => 319, 'required_quantity' => 5];

    // Peu commun - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 322, 'id_evolved_monster' => 323, 'required_quantity' => 5];
    $evolutions[] = ['id_unevolved_monster' => 323, 'id_evolved_monster' => 324, 'required_quantity' => 5];
    // Peu commun - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 325, 'id_evolved_monster' => 326, 'required_quantity' => 5];
    // Peu commun - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 327, 'id_evolved_monster' => 328, 'required_quantity' => 5];

    // Rare - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 331, 'id_evolved_monster' => 332, 'required_quantity' => 10];
    $evolutions[] = ['id_unevolved_monster' => 332, 'id_evolved_monster' => 333, 'required_quantity' => 10];
    // Rare - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 334, 'id_evolved_monster' => 335, 'required_quantity' => 10];
    // Rare - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 336, 'id_evolved_monster' => 337, 'required_quantity' => 10];

    // Épique - Lignée 1
    $evolutions[] = ['id_unevolved_monster' => 340, 'id_evolved_monster' => 341, 'required_quantity' => 15];
    $evolutions[] = ['id_unevolved_monster' => 341, 'id_evolved_monster' => 342, 'required_quantity' => 15];
    // Épique - Lignée 2
    $evolutions[] = ['id_unevolved_monster' => 343, 'id_evolved_monster' => 344, 'required_quantity' => 15];
    // Épique - Lignée 3
    $evolutions[] = ['id_unevolved_monster' => 345, 'id_evolved_monster' => 346, 'required_quantity' => 15];

    $builder = $this->db->table('monster_evolution');

    foreach ($evolutions as $evolution) {
      $builder->insert($evolution);
    }
  }
}
