<?php

namespace App\Models;

use CodeIgniter\Model;

class BoosterContentModel extends Model
{
  protected $table            = 'booster_content';
  protected $allowedFields    = ['id_booster', 'id_monster'];

  protected bool $allowEmptyInserts = false;
  protected bool $updateOnlyChanged = true;

  /**
   * Supprime tous les monstres d'un booster
   */
  public function deleteByBooster($boosterId)
  {
    return $this->where('id_booster', $boosterId)->delete();
  }

  /**
   * Ajoute plusieurs monstres à un booster
   */
  public function addMonstersToBooster($boosterId, array $monsterIds)
  {
    $data = [];
    foreach ($monsterIds as $monsterId) {
      if (!empty($monsterId)) {
        $data[] = [
          'id_booster' => $boosterId,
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
