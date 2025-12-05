<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Traits\DataTableTrait;

class MonsterModel extends Model
{
    use DataTableTrait;

    protected $table            = 'monster';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'App\Entities\Monster';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'name',
        'id_rarity',
        'id_type',
        'attack_power',
        'health_points',
        'evolution_stage',
        'description',
    ];


    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'name'            => 'required|string|max_length[255]',
        'id_rarity'       => 'required|integer',
        'id_type'         => 'required|integer',
        'attack_power'    => 'required|integer',
        'health_points'   => 'required|integer',
        'evolution_stage' => 'required|integer',
        'description'     => 'permit_empty|string',
    ];
    protected $validationMessages   = [
        'name' => [
            'required'   => 'Le nom du monstre est requis.',
            'max_length' => 'Le nom du monstre ne peut pas dépasser 255 caractères.',
        ],
        'id_rarity' => [
            'required' => 'La rareté du monstre est requise.',
            'integer'  => 'La rareté du monstre doit être un entier.',
        ],
        'id_type' => [
            'required' => 'Le type du monstre est requis.',
            'integer'  => 'Le type du monstre doit être un entier.',
        ],
        'attack_power' => [
            'required' => "La puissance d'attaque est requise.",
            'integer'  => "La puissance d'attaque doit être un entier.",
        ],
        'health_points' => [
            'required' => 'Les points de vie sont requis.',
            'integer'  => 'Les points de vie doivent être un entier.',
        ],
        'evolution_stage' => [
            'required' => "Le stade d'évolution est requis.",
            'integer'  => "Le stade d'évolution doit être un entier.",
        ],
        'description' => [
            'permit_empty' => "La description peut être vide.",
            'string'       => "La description doit être une chaîne de caractères.",
        ],
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    /**
     * Configuration pour DataTable
     */
    protected function getDataTableConfig(): array
    {
        return [
            'searchable_fields' => [
                'monster.id',
                'monster.name',
                'rarity.name',
                'monster_type.name',
                'monster.attack_power',
                'monster.health_points',
                'monster.evolution_stage'
            ],
            'joins' => [
                [
                    'table' => 'rarity',
                    'condition' => 'rarity.id = monster.id_rarity',
                    'type' => 'left'
                ],
                [
                    'table' => 'monster_type',
                    'condition' => 'monster_type.id = monster.id_type',
                    'type' => 'left'
                ],
                [
                    'table' => 'media',
                    'condition' => 'media.entity_id = monster.id AND media.entity_type = \'monster\'',
                    'type' => 'left'
                ]
            ],
            'select' => 'monster.*, rarity.name as rarity_name, monster_type.name as type_name, media.file_path as img_url',
            'with_deleted' => false
        ];
    }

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

    /**
     * Récupère les monstres avec les noms de rareté et de type
     */
    public function getMonstersWithRelations()
    {
        return $this->select('monster.*, rarity.name as rarity_name, monster_type.name as type_name')
                    ->join('rarity', 'rarity.id = monster.id_rarity', 'left')
                    ->join('monster_type', 'monster_type.id = monster.id_type', 'left');
    }
}
