<?php

namespace App\Controllers\Front;

use App\Controllers\BaseController;
use App\Controllers\SiteController;
use CodeIgniter\HTTP\ResponseInterface;

class MonsterCollection extends SiteController
{
    public function index()
    {
        $monsterModel = model('MonsterModel');
        $monsterTypeModel = model('MonsterTypeModel');
        $rarityModel = model('RarityModel');
        
        // Pagination avec 30 monstres par page
        $monsters = $monsterModel->paginate(30, 'default');
        $pager = $monsterModel->pager;
        
        // Enrichir les monstres avec leurs données de type et rareté
        $enrichedMonsters = [];
        foreach ($monsters as $monster) {
            // Gérer à la fois les objets et les tableaux
            $idType = is_object($monster) ? $monster->id_type : ($monster['id_type'] ?? null);
            $idRarity = is_object($monster) ? $monster->id_rarity : ($monster['id_rarity'] ?? null);
            
            // Récupérer le type avec ses faiblesses et forces
            $typeData = null;
            $weaknesses = [];
            $strengths = [];
            
            if ($idType) {
                $typeData = $monsterTypeModel->getTypeWithEffectiveness($idType);
                if ($typeData) {
                    $weaknesses = $typeData['weaknesses'] ?? [];
                    $strengths = $typeData['strengths'] ?? [];
                }
            }
            
            $rarity = $idRarity ? $rarityModel->find($idRarity) : null;
            
            $enrichedMonsters[] = [
                'monster' => $monster,
                'type' => $typeData,
                'rarity' => $rarity,
                'weaknesses' => $weaknesses,
                'strengths' => $strengths
            ];
        }
        
        return $this->render('front/collections-monstres/index', [
            'monsters' => $enrichedMonsters,
            'pager' => $pager
        ]);
    }
}
