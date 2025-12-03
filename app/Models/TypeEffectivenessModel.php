<?php
// app/Models/TypeEffectivenessModel.php

namespace App\Models;

use CodeIgniter\Model;

class TypeEffectivenessModel extends Model
{
    protected $table            = 'type_effectiveness';
    protected $primaryKey       = ['id_attacking_type', 'id_defending_type']; // Clé composite
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_attacking_type',
        'id_defending_type',
        'multiplier',
    ];

    protected $validationRules = [
        'id_attacking_type' => 'required|integer|is_not_unique[monster_type.id]',
        'id_defending_type' => 'required|integer|is_not_unique[monster_type.id]',
        'multiplier' => 'required|decimal|greater_than[0]',
    ];

    protected $validationMessages = [
        'id_attacking_type' => [
            'required' => 'Le type attaquant est obligatoire.',
            'integer' => 'Le type attaquant doit être un nombre.',
            'is_not_unique' => 'Le type attaquant n\'existe pas.'
        ],
        'id_defending_type' => [
            'required' => 'Le type défenseur est obligatoire.',
            'integer' => 'Le type défenseur doit être un nombre.',
            'is_not_unique' => 'Le type défenseur n\'existe pas.'
        ],
        'multiplier' => [
            'required' => 'Le multiplicateur est obligatoire.',
            'decimal' => 'Le multiplicateur doit être un nombre décimal.',
            'greater_than' => 'Le multiplicateur doit être supérieur à 0.'
        ]
    ];

    /**
     * Récupère l'efficacité entre deux types
     */
    public function getEffectiveness(int $attackingType, int $defendingType): ?array
    {
        return $this->where([
            'id_attacking_type' => $attackingType,
            'id_defending_type' => $defendingType
        ])->first();
    }

    /**
     * Crée ou met à jour une efficacité
     */
    public function setEffectiveness(int $attackingType, int $defendingType, float $multiplier): bool
    {
        $existing = $this->getEffectiveness($attackingType, $defendingType);

        $data = [
            'id_attacking_type' => $attackingType,
            'id_defending_type' => $defendingType,
            'multiplier' => $multiplier
        ];

        if ($existing) {
            // Update - avec clé composite, on doit utiliser where
            return $this->where([
                'id_attacking_type' => $attackingType,
                'id_defending_type' => $defendingType
            ])->set(['multiplier' => $multiplier])->update();
        } else {
            // Insert
            return (bool) $this->insert($data);
        }
    }

    /**
     * Supprime toutes les efficacités d'un type
     */
    public function deleteByType(int $typeId): bool
    {
        return $this->where('id_attacking_type', $typeId)
            ->orWhere('id_defending_type', $typeId)
            ->delete();
    }
}