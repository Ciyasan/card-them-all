<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MonsterTypeLogoSeeder extends Seeder
{
  public function run(): void
  {
    // Logos associés aux types de monstres via le système Media
    // Les fichiers doivent être placés dans public/uploads/monster-types/
    // Noms de fichiers attendus : fire.png, water.png, plant.png, etc.
    
    // Date fixe pour correspondre aux images existantes
    $year = '2025';
    $month = '12';
    
    $medias = [
      [
        'file_path' => 'uploads/monster-types/' . $year . '/' . $month . '/fire.png',
        'entity_id' => 1,
        'entity_type' => 'monster_type',
        'title' => 'Logo Feu',
        'alt' => 'Icône type Feu',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'file_path' => 'uploads/monster-types/' . $year . '/' . $month . '/plant.png',
        'entity_id' => 2,
        'entity_type' => 'monster_type',
        'title' => 'Logo Plante',
        'alt' => 'Icône type Plante',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'file_path' => 'uploads/monster-types/' . $year . '/' . $month . '/water.png',
        'entity_id' => 3,
        'entity_type' => 'monster_type',
        'title' => 'Logo Eau',
        'alt' => 'Icône type Eau',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'file_path' => 'uploads/monster-types/' . $year . '/' . $month . '/normal.png',
        'entity_id' => 4,
        'entity_type' => 'monster_type',
        'title' => 'Logo Normal',
        'alt' => 'Icône type Normal',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'file_path' => 'uploads/monster-types/' . $year . '/' . $month . '/light.png',
        'entity_id' => 5,
        'entity_type' => 'monster_type',
        'title' => 'Logo Lumière',
        'alt' => 'Icône type Lumière',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'file_path' => 'uploads/monster-types/' . $year . '/' . $month . '/dark.png',
        'entity_id' => 6,
        'entity_type' => 'monster_type',
        'title' => 'Logo Ténèbres',
        'alt' => 'Icône type Ténèbres',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'file_path' => 'uploads/monster-types/' . $year . '/' . $month . '/electric.png',
        'entity_id' => 7,
        'entity_type' => 'monster_type',
        'title' => 'Logo Électrique',
        'alt' => 'Icône type Électrique',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'file_path' => 'uploads/monster-types/' . $year . '/' . $month . '/air.png',
        'entity_id' => 8,
        'entity_type' => 'monster_type',
        'title' => 'Logo Air',
        'alt' => 'Icône type Air',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ],
      [
        'file_path' => 'uploads/monster-types/' . $year . '/' . $month . '/earth.png',
        'entity_id' => 9,
        'entity_type' => 'monster_type',
        'title' => 'Logo Terre',
        'alt' => 'Icône type Terre',
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ]
    ];

    $builder = $this->db->table('media');

    foreach ($medias as $media) {
      // Supprimer l'ancien média s'il existe
      $builder->where('entity_id', $media['entity_id'])
              ->where('entity_type', 'monster_type')
              ->delete();
      
      // Insérer le nouveau
      $builder->insert($media);
    }
  }
}
