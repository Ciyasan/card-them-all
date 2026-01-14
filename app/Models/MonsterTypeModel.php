<?php

namespace App\Models;

use CodeIgniter\Model;

class MonsterTypeModel extends Model
{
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

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'name'  => 'required|string|max_length[255]',
        'color' => 'permit_empty|string|max_length[7]',
    ];
    protected $validationMessages   = [
        'name' => [
            'required'   => 'Le nom du type est requis.',
            'max_length' => 'Le nom du type ne peut pas dépasser 255 caractères.',
        ],
    ];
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

    public function getAllTypes(){
        $this->select('monster_type.id, name, color, media.file_path as logo');
        $this->join('media', 'media.entity_id = monster_type.id AND media.entity_type = "monster_type"', 'left');
        return $this->findAll();
    }

    public function getTypeWithEffectiveness(int $id): ?array
    {
        // Récupérer le type avec son logo
        $this->select('monster_type.*, media.file_path as logo');
        $this->join('media', 'media.entity_id = monster_type.id AND media.entity_type = "monster_type"', 'left');
        $type = $this->find($id);
        
        if (!$type) {
            return null;
        }

        $effectivenessModel = new TypeEffectivenessModel();

        // Récupérer les forces (attaque x1.5)
        $type['strengths'] = $effectivenessModel
            ->select('type_effectiveness.*, monster_type.name as defending_name, monster_type.color, media.file_path as logo')
            ->join('monster_type', 'monster_type.id = type_effectiveness.id_defending_type')
            ->join('media', 'media.entity_id = monster_type.id AND media.entity_type = "monster_type"', 'left')
            ->where('id_attacking_type', $id)
            ->where('multiplier', 1.5)
            ->findAll();

        // Récupérer les faiblesses (attaque x0.5)
        $type['weaknesses'] = $effectivenessModel
            ->select('type_effectiveness.*, monster_type.name as defending_name, monster_type.color, media.file_path as logo')
            ->join('monster_type', 'monster_type.id = type_effectiveness.id_defending_type')
            ->join('media', 'media.entity_id = monster_type.id AND media.entity_type = "monster_type"', 'left')
            ->where('id_attacking_type', $id)
            ->where('multiplier', 0.5)
            ->findAll();

        return $type;
    }

    
}
