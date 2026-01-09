<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MonsterMediaSeeder extends Seeder
{
  public function run(): void
  {
    // Images des monstres via le système Media
    // Les fichiers générés sont dans uploads/monsters/2025/12/
    // Format: monster_1.png, monster_2.png, etc.

    // Date fixe pour correspondre aux images existantes
    $year = '2025';
    $month = '12';

    // Récupérer tous les monstres
    $monsterModel = new \App\Models\MonsterModel();
    $monsters = $monsterModel->findAll();

    $medias = [];

    foreach ($monsters as $monster) {
      $monsterId = $monster->id;
      $monsterName = $monster->name;

      // Chemin de l'image du monstre
      $filePath = "uploads/monsters/{$year}/{$month}/monster_{$monsterId}.png";

      // Vérifier si le fichier existe physiquement
      $fullPath = FCPATH . $filePath;

      if (!file_exists($fullPath)) {
        // Si l'image n'existe pas, utiliser une image par défaut
        $filePath = "assets/img/default-monster.png";
      }

      $medias[] = [
        'file_path' => $filePath,
        'entity_id' => $monsterId,
        'entity_type' => 'monster',
        'title' => "Image de {$monsterName}",
        'alt' => "Monstre {$monsterName}",
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ];
    }

    $builder = $this->db->table('media');

    foreach ($medias as $media) {
      // Supprimer l'ancien média s'il existe
      $builder->where('entity_id', $media['entity_id'])
        ->where('entity_type', 'monster')
        ->delete();

      // Insérer le nouveau
      $builder->insert($media);
    }

    echo "✓ " . count($medias) . " images de monstres enregistrées\n";
  }
}
