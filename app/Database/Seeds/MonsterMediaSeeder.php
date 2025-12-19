<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MonsterMediaSeeder extends Seeder
{
  public function run(): void
  {
    // Images des monstres via le système Media
    // Les fichiers générés sont dans uploads/monsters/2025/12/
    // Format: monstre_1.png, monstre_2.png, etc.
    // Pour les types non générés, on utilise un placeholder (assets/img/default.png)
    
    $year = '2025';
    $month = '12';
    
    // Types avec images générées : Feu (1), Plante (2), Eau (3)
    $generatedTypes = [1, 2, 3];
    
    // Récupérer tous les monstres
    $monsterModel = new \App\Models\MonsterModel();
    $monsters = $monsterModel->findAll();
    
    $medias = [];
    
    foreach ($monsters as $monster) {
      $monsterId = $monster['id'];
      $monsterName = $monster['name'];
      $typeId = $monster['id_type'];
      
      // Si le type a été généré, utiliser l'image réelle
      if (in_array($typeId, $generatedTypes)) {
        $filePath = "uploads/monsters/{$year}/{$month}/monstre_{$monsterId}.png";
      } else {
        // Sinon, utiliser le placeholder
        $filePath = "assets/img/default.png";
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
