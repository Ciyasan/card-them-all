<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Traits\DataTableTrait;

class BoosterModel extends Model
{
  use DataTableTrait;

  protected $table            = 'booster';
  protected $primaryKey       = 'id';
  protected $useAutoIncrement = true;
  protected $returnType       = 'array';
  protected $useSoftDeletes   = false;
  protected $protectFields    = true;
  protected $allowedFields    = [
    'name',
    'monster_quantity',
    'base_booster_cost',
    'description',
    'id_generation'
  ];

  protected bool $allowEmptyInserts = false;
  protected bool $updateOnlyChanged = true;

  protected $useTimestamps = true;
  protected $dateFormat    = 'datetime';
  protected $createdField  = 'created_at';
  protected $updatedField  = 'updated_at';
  protected $deletedField  = 'deleted_at';

  protected $validationRules      = [
    'name' => 'required|string|max_length[255]',
    'monster_quantity' => 'required|integer|greater_than[0]',
    'base_booster_cost' => 'required|integer|greater_than[0]',
    'id_generation' => 'required|integer',
  ];

  protected $validationMessages   = [
    'name' => [
      'required' => 'Le nom du booster est requis.',
      'max_length' => 'Le nom ne peut pas dépasser 255 caractères.',
    ],
    'monster_quantity' => [
      'required' => 'La quantité de monstres est requise.',
      'integer' => 'La quantité doit être un nombre entier.',
      'greater_than' => 'La quantité doit être supérieure à 0.',
    ],
    'base_booster_cost' => [
      'required' => 'Le coût du booster est requis.',
      'integer' => 'Le coût doit être un nombre entier.',
      'greater_than' => 'Le coût doit être supérieur à 0.',
    ],
    'id_generation' => [
      'required' => 'La génération est requise.',
      'integer' => 'La génération doit être valide.',
    ],
  ];

  protected $skipValidation       = false;
  protected $cleanValidationRules = true;

  protected $allowCallbacks = true;
  protected $beforeInsert   = [];
  protected $afterInsert    = [];
  protected $beforeUpdate   = [];
  protected $afterUpdate    = [];
  protected $beforeFind     = [];
  protected $afterFind      = [];
  protected $beforeDelete   = [];
  protected $afterDelete    = [];

  public function getDataTableConfig(): array
  {
    return [
      'searchable_fields' => [
        'booster.name',
        'booster.description',
        'generation.name',
      ],
      'joins' => [
        [
          'table' => 'generation',
          'condition' => 'generation.id = booster.id_generation',
          'type' => 'left'
        ]
      ],
      'select' => 'booster.*, generation.name as generation_name'
    ];
  }

  /**
   * Récupère un booster avec ses monstres
   */
  public function getBoosterWithMonsters($id)
  {
    $booster = $this->find($id);

    if ($booster) {
      $db = \Config\Database::connect();
      $monsters = $db->table('booster_content')
        ->select('monster.id, monster.name')
        ->join('monster', 'monster.id = booster_content.id_monster')
        ->where('booster_content.id_booster', $id)
        ->get()
        ->getResultArray();

      $booster['monsters'] = $monsters;
    }

    return $booster;
  }
}
