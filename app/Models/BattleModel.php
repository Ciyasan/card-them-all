<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Traits\DataTableTrait;

class BattleModel extends Model
{
    use DataTableTrait;

    protected $table            = 'battle';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_team1',
        'id_team2',
        'id_winner',
        'id_battle_type',
    ];

    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public function getDataTableConfig(): array
    {
        return [
            'searchable_fields' => [
                'battle.id',
                'team1.name',
                'team2.name',
                'winner.username',
                'battle_type.name',
            ],
            'joins' => [
                [
                    'table' => 'battle_team as team1',
                    'condition' => 'team1.id = battle.id_team1',
                    'type' => 'left'
                ],
                [
                    'table' => 'battle_team as team2',
                    'condition' => 'team2.id = battle.id_team2',
                    'type' => 'left'
                ],
                [
                    'table' => 'users as winner',
                    'condition' => 'winner.id = battle.id_winner',
                    'type' => 'left'
                ],
                [
                    'table' => 'battle_type',
                    'condition' => 'battle_type.id = battle.id_battle_type',
                    'type' => 'left'
                ]
            ],
            'select' => 'battle.*, team1.name as team1_name, team2.name as team2_name, winner.username as winner_name, battle_type.name as battle_type_name, battle_type.id_booster, battle_type.quantity',
        ];
    }

    /**
     * Récupère une bataille avec toutes ses informations
     */
    public function getBattleWithDetails($id)
    {
        return $this->select('battle.*, 
                             team1.name as team1_name, 
                             team2.name as team2_name, 
                             winner.username as winner_name, 
                             battle_type.name as battle_type_name,
                             battle_type.id_booster,
                             battle_type.quantity')
            ->join('battle_team as team1', 'team1.id = battle.id_team1', 'left')
            ->join('battle_team as team2', 'team2.id = battle.id_team2', 'left')
            ->join('users as winner', 'winner.id = battle.id_winner', 'left')
            ->join('battle_type', 'battle_type.id = battle.id_battle_type', 'left')
            ->where('battle.id', $id)
            ->first();
    }
}
