<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Traits\DataTableTrait;
use CodeIgniter\HTTP\ResponseInterface;

class BoosterCollection extends AdminController
{
    use DataTableTrait;

    protected $breadcrumb = [['text' => 'Dashboard', 'url' => '/admin/dashboard']];

    public function index()
    {
        $data = [
            'title' => 'Collections de boosters',
        ];
        $this->addBreadcrumb('Collections de boosters', '');
        return $this->render('admin/collections-boosters/index', $data);
    }

    /**
     * Supprime une collection de booster
     */
    public function delete()
    {
        // Vérifier que c'est une requête AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Requête non autorisée'
            ]);
        }

        $bcm = model('BoosterCollectionModel');
        $id = $this->request->getPost('id');

        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID manquant'
            ]);
        }

        // Vérifier que la collection de booster existe
        $collectionb = $bcm->find($id);
        if (!$collectionb) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Collection non trouvée'
            ]);
        }

        // Suppression
        if ($bcm->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'La collection a été supprimée avec succès !'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => $bcm->errors() ?: 'Erreur lors de la suppression'
            ]);
        }
    }
}