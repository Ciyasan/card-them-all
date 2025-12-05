<?php

namespace App\Models;

use CodeIgniter\Model;

class BattlingMonsterModel extends Model
{
    protected $table            = 'battling_monster';
    protected $allowedFields    = ['id_monster', 'id_battle_team'];
    
    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    /**
     * Supprime tous les monstres d'une équipe
     */
    public function deleteByTeam($teamId)
    {
        return $this->where('id_battle_team', $teamId)->delete();
    }

    /**
     * Ajoute plusieurs monstres à une équipe
     */
    public function addMonstersToTeam($teamId, array $monsterIds)
    {
        $data = [];
        foreach ($monsterIds as $monsterId) {
            if (!empty($monsterId)) {
                $data[] = [
                    'id_battle_team' => $teamId,
                    'id_monster' => $monsterId
                ];
            }
        }
        
        if (!empty($data)) {
            return $this->insertBatch($data);
        }
        
        return true;
    }
}
