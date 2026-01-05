<?php

namespace App\Controllers\Front;

use App\Controllers\SiteController;
use App\Models\BoosterCollectionModel;

class Booster extends SiteController
{
    protected $menu = 'home';

    /**
     * Ajoute un booster commun gratuit à la collection de l'utilisateur
     */
    public function claimFreeBooster()
    {
        // Vérifier que c'est une requête AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Requête non autorisée'
            ]);
        }

        // Vérifier que l'utilisateur est connecté
        if (!auth()->loggedIn()) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Vous devez être connecté pour réclamer un booster'
            ]);
        }

        $userId = auth()->user()->id;
        $commonBoosterId = 1; // ID du booster commun

        $boosterCollectionModel = new BoosterCollectionModel();

        // Vérifier si l'utilisateur a déjà ce booster dans sa collection
        $existingBooster = $boosterCollectionModel
            ->where('id_user', $userId)
            ->where('id_booster', $commonBoosterId)
            ->first();

        if ($existingBooster) {
            // Incrémenter la quantité
            $newQuantity = $existingBooster['quantity'] + 1;
            $boosterCollectionModel
                ->where('id_user', $userId)
                ->where('id_booster', $commonBoosterId)
                ->set(['quantity' => $newQuantity])
                ->update();
        } else {
            // Ajouter un nouveau booster à la collection
            $boosterCollectionModel->insert([
                'id_user' => $userId,
                'id_booster' => $commonBoosterId,
                'quantity' => 1
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Booster commun ajouté à votre collection !'
        ]);
    }
}
