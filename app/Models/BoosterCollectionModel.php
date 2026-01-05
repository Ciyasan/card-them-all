<?php

namespace App\Models;

use App\Traits\DataTableTrait;
use CodeIgniter\Model;

class BoosterCollectionModel extends Model
{
    use DataTableTrait;

    protected $table            = 'booster_collection';
    protected $primaryKey       = ['id_user', 'id_booster'];
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_user',
        'id_booster',
        'quantity',
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules = [
        'id_user' => 'required|integer',
        'id_booster' => 'required|integer',
        'quantity' => 'required|integer',
    ];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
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
                'users.username',
                'booster.name'
            ],
            'joins' => [
                [
                    'table' => 'users',
                    'condition' => 'booster_collection.id_user = users.id',
                    'type' => 'left',
                ],
                [
                    'table' => 'booster',
                    'condition' => 'booster.id = booster_collection.id_booster',
                    'type' => 'left',
                ]
            ],
            'select' => 'booster_collection.*, users.username, booster.name'
        ];
    }
}
