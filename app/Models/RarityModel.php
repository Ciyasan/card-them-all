<?php

namespace App\Models;

use App\Controllers\Admin\Rarity;
use CodeIgniter\Model;
use App\Traits\DataTableTrait;

class RarityModel extends Model
{
    use DataTableTrait;
    protected $table            = 'rarity';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'drop_rate',
        'color_background',
    ];
    // Validation
    protected $validationRules      = [
        'name' => 'required|max_length[255]|is_unique[rarity.name,id,{id}]',
        'drop_rate' => 'required',
        'color_background' => 'required|max_length[7]',
    ];
    protected $validationMessages   = [
        'name' => [
            'required' => 'Le nom est obligatoire.',
            'max_length' => 'le nom ne peut pas dépasser 255 caractères.',
            'is_unique' => 'Ce nom existe déjà.'
        ],
        'drop_rate' => [
            'required' => 'La taux de drop est obligatoire.',
            ],
        'color_background' => [
          'required' => 'La couleur est obligatoire.',
          'max_length' => 'le nom ne peut pas dépasser 7 caractères',
        ],
    ];
      public function getDataTableConfig(): array
    {
       return [
           'searchable_fields' => [
               'name',
               'drop_rate',
               'color_background',
           ],
           'joins' => [],
           'select' => '*',
       ];
    }
}
