<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Traits\DataTableTrait;
use CodeIgniter\HTTP\ResponseInterface;

class MonsterCollection extends AdminController
{
    use DataTableTrait;

    protected $breadcrumb = [['text' => 'Dashboard', 'url' => '/admin/dashboard']];
    public function index()
    {
        $data = [
            'title' => 'Collections de monstres',
        ];
             $this->addBreadcrumb('Collections', '');
             return $this->render('admin/collections-monstres/index', $data);
    }

    public function delete()
    {
        // Vérifier que c'est une requête AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Requête non autorisée'
            ]);
        }

        $mcm = model('MonsterCollectionModel');
        $id = $this->request->getPost('id');

        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID manquant'
            ]);
        }

        // Vérifier que la collection de monstre existe
        $collectionm = $mcm->find($id);
        if (!$collectionm) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Collection non trouvée'
            ]);
        }

        // Suppression
        if ($mcm->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'La collection a été supprimée avec succès !'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => $mcm->errors() ?: 'Erreur lors de la suppression'
            ]);
        }
    }
}

