<?php
// app/Models/MonsterModel.php

namespace App\Models;

use CodeIgniter\Model;

class MonsterModel extends Model
{
    protected $table            = 'monster';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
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

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    protected $validationRules = [
        'name' => 'required|max_length[255]|is_unique[monster.name,id,{id}]',
        'id_rarity' => 'required|integer|is_not_unique[rarity.id]',
        'id_type' => 'required|integer|is_not_unique[monster_type.id]',
        'attack_power' => 'required|integer|greater_than[0]',
        'health_points' => 'required|integer|greater_than[0]',
        'evolution_stage' => 'permit_empty|integer|greater_than_equal_to[0]',
    ];
}