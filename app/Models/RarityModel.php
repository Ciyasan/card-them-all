<?php

namespace App\Models;

use App\Traits\Select2Searchable;
use CodeIgniter\Model;
use App\Traits\DataTableTrait;

class RarityModel extends Model
{
    use DataTableTrait, Select2Searchable;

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

    // Validation (sans is_unique car géré dans le contrôleur)
    protected $validationRules = [
        'name' => 'required|max_length[255]',
        'drop_rate' => 'required|decimal',
        'color_background' => 'required|max_length[7]',
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Le nom est obligatoire.',
            'max_length' => 'Le nom ne peut pas dépasser 255 caractères.',
        ],
        'drop_rate' => [
            'required' => 'Le taux de drop est obligatoire.',
            'decimal' => 'Le taux de drop doit être un nombre décimal.',
        ],
        'color_background' => [
            'required' => 'La couleur est obligatoire.',
            'max_length' => 'La couleur ne peut pas dépasser 7 caractères.',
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