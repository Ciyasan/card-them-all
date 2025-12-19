<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class GenerationSeeder extends Seeder
{
  public function run(): void
  {
    $generations = [
      [
        'id' => 1,
        'name' => 'Alpha',
        'description' => 'La première génération de monstres, comprenant les créatures originales et fondatrices de l\'univers Card Them All.'
      ]
    ];

    $builder = $this->db->table('generation');

    foreach ($generations as $generation) {
      $builder->insert($generation);
    }
  }
}
