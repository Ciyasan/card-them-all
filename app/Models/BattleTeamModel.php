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

    /**
     * Surcharge de la méthode getPaginated pour inclure les monstres
     */
    public function getPaginated($start, $length, $searchValue, $orderColumnName, $orderDirection)
    {
        // Utiliser la logique du trait directement
        $config = $this->getDataTableConfig();
        $builder = $this->prepareBuilder();

        // Applique la recherche
        $this->applySearch($builder, $searchValue, $config['searchable_fields']);

        // Applique le tri
        if ($orderColumnName && $orderDirection) {
            $builder->orderBy($orderColumnName, $orderDirection);
        }

        $builder->limit($length, $start);

        $results = $builder->get()->getResultArray();
        
        // Enrichir chaque équipe avec ses monstres
        foreach ($results as &$team) {
            $team['monsters'] = $this->getTeamMonsters($team['id']);
        }
        
        return $results;
    }

    /**
     * Récupère les monstres d'une équipe avec leurs avatars
     */
    public function getTeamMonsters($teamId)
    {
        $db = \Config\Database::connect();
        
        $monsters = $db->table('battling_monster')
            ->select('monster.id, monster.name, media.file_path as avatar')
            ->join('monster', 'monster.id = battling_monster.id_monster')
            ->join('media', 'media.entity_id = monster.id AND media.entity_type = "monster"', 'left')
            ->where('battling_monster.id_battle_team', $teamId)
            ->get()
            ->getResultArray();
        
        return $monsters;
    }
}
