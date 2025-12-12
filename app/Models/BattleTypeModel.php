<?php

namespace App\Models;

use App\Traits\Select2Searchable;
use CodeIgniter\Model;
use App\Traits\DataTableTrait;

class BattleTypeModel extends Model
{
    use DataTableTrait, Select2Searchable;

    protected $table            = 'battle_type';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'id_booster',
        'quantity',
    ];

    // Validation
    protected $validationRules = [
        'name' => 'required|max_length[255]',
        'id_booster' => 'required|integer',
        'quantity' => 'required|integer|greater_than[0]',
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Le nom est obligatoire.',
            'max_length' => 'Le nom ne peut pas dépasser 255 caractères.',
        ],
        'id_booster' => [
            'required' => 'Le booster est obligatoire.',
            'integer' => 'Le booster doit être valide.',
        ],
        'quantity' => [
            'required' => 'La quantité est obligatoire.',
            'integer' => 'La quantité doit être un nombre entier.',
            'greater_than' => 'La quantité doit être supérieure à 0.',
        ],
    ];

    public function getDataTableConfig(): array
    {
        return [
            'searchable_fields' => [
                'battle_type.name',
                'booster.name',
            ],
            'joins' => [
                [
                    'table' => 'booster',
                    'condition' => 'booster.id = battle_type.id_booster',
                    'type' => 'left'
                ]
            ],
            'select' => 'battle_type.*, booster.name as booster_name',
        ];
    }
}
