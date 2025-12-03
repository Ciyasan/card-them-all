<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Traits\DataTableTrait;

class BattleTeamModel extends Model
{
    use DataTableTrait;
    protected $table            = 'battle_team';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_user', 'name'];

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
    protected $validationRules      = ['id_user' => 'required|integer', 'name' => 'required|string|max_length[255]'];
    protected $validationMessages   = ['id_user' => ['required' => 'L\'ID utilisateur est obligatoire.', 'integer' => 'L\'ID utilisateur doit être un entier.'], 'name' => ['required' => 'Le nom est obligatoire.', 'max_length' => 'Le nom ne peut pas dépasser 255 caractères.']];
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
                'name',
                'description',
            ],
            'joins' => [],
            'select' => 'battle_team.*'
        ];
    }
}
