<?php
// app/Models/MonsterTypeModel.php

namespace App\Models;

use App\Traits\DataTableTrait;
use App\Traits\Select2Searchable;
use CodeIgniter\Model;

class MonsterTypeModel extends Model
{
    use DataTableTrait, Select2Searchable;

    protected $table            = 'monster_type';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'color',
    ];

    // Validation
    protected $validationRules      = [];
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
                'monster_type.name',
                'monster_type.color',
            ],
            'joins' => [
                [
                    'table' => 'media',
                    'condition' => 'monster_type.id = media.entity_id AND media.entity_type = \'monster_type\'',
                    'type' => 'left'
                ]
            ],
            'select' => 'monster_type.id, monster_type.name, monster_type.color, media.file_path as image_url',
        ];
    }

    /**
     * Récupère toutes les efficacités pour un type donné
     *
     * @param int $typeId
     * @return array
     */
    public function getTypeEffectiveness(int $typeId): array
    {
        $db = \Config\Database::connect();

        // Récupérer les types contre lesquels ce type attaque
        $attacking = $db->table('type_effectiveness te')
            ->select('te.id_defending_type, te.multiplier, mt.name as defending_type_name, mt.color as defending_type_color')
            ->join('monster_type mt', 'mt.id = te.id_defending_type', 'left')
            ->where('te.id_attacking_type', $typeId)
            ->get()
            ->getResultArray();

        // Récupérer les types contre lesquels ce type défend
        $defending = $db->table('type_effectiveness te')
            ->select('te.id_attacking_type, te.multiplier, mt.name as attacking_type_name, mt.color as attacking_type_color')
            ->join('monster_type mt', 'mt.id = te.id_attacking_type', 'left')
            ->where('te.id_defending_type', $typeId)
            ->get()
            ->getResultArray();

        return [
            'attacking' => $attacking,
            'defending' => $defending
        ];
    }

    /**
     * Récupère un type avec toutes ses efficacités
     *
     * @param int $id
     * @return array|null
     */
    public function getTypeWithEffectiveness(int $id): ?array
    {
        $type = $this->find($id);

        if (!$type) {
            return null;
        }

        $type['effectiveness'] = $this->getTypeEffectiveness($id);

        return $type;
    }
}