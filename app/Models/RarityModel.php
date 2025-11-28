<?php

namespace App\Models;

use CodeIgniter\Model;

class RarityModel extends Model
{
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

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'name'             => 'required|string|max_length[255]',
        'drop_rate'        => 'required|decimal',
        'color_background' => 'permit_empty|string|max_length[7]',
    ];
    protected $validationMessages   = [
        'name' => [
            'required'   => 'Le nom de la rareté est requis.',
            'max_length' => 'Le nom de la rareté ne peut pas dépasser 255 caractères.',
        ],
        'drop_rate' => [
            'required' => 'Le taux de drop est requis.',
            'decimal'  => 'Le taux de drop doit être un nombre décimal.',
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
}
