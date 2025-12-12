<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BattleModel;
use App\Models\BoosterCollectionModel;
use CodeIgniter\HTTP\ResponseInterface;

class Battle extends AdminController
{
    protected $battleModel;
    protected $boosterCollectionModel;

    public function __construct()
    {
        $this->battleModel = new BattleModel();
        $this->boosterCollectionModel = model('BoosterCollectionModel');
    }

    /**
     * Affiche la liste de toutes les batailles
     */
    public function index()
    {
        $data = [
            'title' => 'Liste des Batailles',
        ];

        return $this->render('admin/battle/index', $data);
    }

    /**
     * Supprime une bataille et retire la récompense au gagnant
     */
    public function delete($id)
    {
        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID de la bataille manquant'
            ]);
        }

        // Récupérer les informations de la bataille
        $battle = $this->battleModel->getBattleWithDetails($id);

        if (!$battle) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Bataille non trouvée'
            ]);
        }

        // Retirer la récompense au gagnant (boosters)
        if ($battle['id_winner'] && $battle['id_booster'] && $battle['quantity']) {
            try {
                // Récupérer les boosters du gagnant pour ce type
                $userBoosters = $this->boosterCollectionModel
                    ->where('id_user', $battle['id_winner'])
                    ->where('id_booster', $battle['id_booster'])
                    ->orderBy('id', 'ASC')
                    ->findAll($battle['quantity']); // Récupérer uniquement la quantité gagnée

                // Supprimer uniquement la quantité gagnée
                if (!empty($userBoosters)) {
                    $boosterIds = array_column($userBoosters, 'id');
                    $deletedCount = $this->boosterCollectionModel
                        ->whereIn('id', $boosterIds)
                        ->delete(null, false);
                    
                    log_message('info', "Récompense retirée pour le gagnant {$battle['id_winner']} : {$deletedCount} booster(s) de type {$battle['id_booster']} supprimés");
                } else {
                    log_message('warning', "Aucun booster trouvé à retirer pour le gagnant {$battle['id_winner']}");
                }
            } catch (\Exception $e) {
                log_message('error', "Erreur lors du retrait de la récompense : " . $e->getMessage());
            }
        }

        // Supprimer la bataille
        if ($this->battleModel->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Bataille supprimée avec succès et récompense retirée au gagnant'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la bataille'
            ]);
        }
    }
}
