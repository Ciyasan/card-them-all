<?php

namespace App\Models;

use App\Traits\DataTableTrait;
use CodeIgniter\Model;

class MonsterCollectionModel extends Model
{
    use DataTableTrait;
    protected $table            = 'monster_collection';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_user',
        'id_monster',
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
    protected $validationRules      = [
        'id_user' =>  'required|integer',
        'id_monster' =>  'required|integer',
        'quantity' =>  'required|integer',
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
        return[
            'searchable_fields' => [
                'users.username',
                'monster.name'
            ],
            'joins' => [
                [
                    'table' => 'users',
                    'condition' => 'monster_collection.id_user = users.id',
                    'type' => 'left',
                ],
                [
                    'table' => 'monster',
                    'condition' => 'monster.id = monster_collection.id_monster',
                    'type' => 'left',
                ]
                ],
            'select' => 'monster_collection.*, users.username, monster.name'
        ];
    }
}
