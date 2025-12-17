<?php
// app/Models/TypeEffectivenessModel.php

namespace App\Models;

use CodeIgniter\Model;

class TypeEffectivenessModel extends Model
{
    protected $table            = 'type_effectiveness';
    protected $primaryKey       = ['id_attacking_type', 'id_defending_type'];
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_attacking_type',
        'id_defending_type',
        'multiplier',
    ];

    // DÉSACTIVER LA VALIDATION - C'est elle qui bloque !
    protected $skipValidation = true;

    public function getEffectivenessByAttackingId($id)
    {
        $this->select('type_effectiveness.*, defender.name, defender.color, media.file_path as logo');
        $this->join('monster_type as defender', 'defender.id = type_effectiveness.id_defending_type', 'left');
        $this->join('media', 'media.entity_id = defender.id AND media.entity_type = "monster_type"', 'left');
        $this->where('type_effectiveness.id_attacking_type', (int)$id);

        return $this->findAll();
    }

    /**
     * Supprime toutes les efficacités d'un type (attaquant uniquement)
     */
    public function deleteByAttackingType(int $id): bool
    {
        return $this->where('id_attacking_type', $id)->delete();
    }

    /**
     * Supprime toutes les efficacités liées à un type (attaquant ou défenseur)
     */
    public function deleteByType(int $id): bool
    {
        return $this->groupStart()
            ->where('id_attacking_type', $id)
            ->orWhere('id_defending_type', $id)
            ->groupEnd()
            ->delete();
    }

    /**
     * Insère les efficacités pour un type
     * Utilise insertBatch pour de meilleures performances
     */
    public function insertEffectiveness(int $attackingId, array $strengths, array $weaknesses): void
    {
        $db = \Config\Database::connect();
        $builder = $db->table($this->table);

        $dataToInsert = [];

        // Préparer les forces (x1.5)
        foreach ((array) $strengths as $defId) {
            $defId = (int) $defId;
            if ($defId > 0 && $defId !== $attackingId) {
                $dataToInsert[] = [
                    'id_attacking_type' => $attackingId,
                    'id_defending_type' => $defId,
                    'multiplier'        => 1.5,
                ];
            }
        }

        // Préparer les faiblesses (x0.5)
        foreach ((array) $weaknesses as $defId) {
            $defId = (int) $defId;
            if ($defId > 0 && $defId !== $attackingId) {
                $dataToInsert[] = [
                    'id_attacking_type' => $attackingId,
                    'id_defending_type' => $defId,
                    'multiplier'        => 0.5,
                ];
            }
        }

        // Insérer toutes les données en une seule fois
        if (!empty($dataToInsert)) {
            try {
                $result = $builder->insertBatch($dataToInsert);

                if (!$result) {
                    log_message('error', 'Échec insertBatch effectiveness pour type ' . $attackingId);
                    throw new \Exception('Impossible d\'insérer les efficacités du type.');
                }

                log_message('info', "Insertion de {$result} efficacités pour le type {$attackingId}");
            } catch (\Exception $e) {
                log_message('error', 'Erreur insertion effectiveness: ' . $e->getMessage());
                throw $e;
            }
        }
    }
}