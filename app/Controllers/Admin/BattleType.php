<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BoosterModel;
use App\Models\BattleTypeModel;
use CodeIgniter\HTTP\ResponseInterface;

class BattleType extends AdminController
{
    public function index()
    {
        $boosterModel = new BoosterModel();
        $boosters = $boosterModel->findAll();

        $data = [
            'title' => 'Liste des Types de batailles',
            'boosters' => $boosters,
        ];
        return $this->render('admin/battle-type/index', $data);
    }

    public function save($id = null)
    {
        $battleTypeModel = new BattleTypeModel();
        $data = $this->request->getPost();

        if ($id) {
            // Mise à jour
            if ($battleTypeModel->update($id, $data)) {
                $this->success('Type de bataille mis à jour avec succès');
            } else {
                foreach ($battleTypeModel->errors() as $error) {
                    $this->error($error);
                }
            }
        } else {
            // Création
            $battleTypeId = $battleTypeModel->insert($data, true);
            if ($battleTypeId) {
                $this->success('Type de bataille créé avec succès');
            } else {
                foreach ($battleTypeModel->errors() as $error) {
                    $this->error($error);
                }
            }
        }
        return redirect()->to('admin/types-batailles');
    }

    public function get($id)
    {
        $battleTypeModel = new BattleTypeModel();
        $battleType = $battleTypeModel->find($id);

        if (!$battleType) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Type de bataille non trouvé'
            ]);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'id' => $battleType['id'],
                'name' => $battleType['name'],
                'id_booster' => $battleType['id_booster'],
                'quantity' => $battleType['quantity'],
            ]
        ]);
    }

    public function delete($id)
    {
        $battleTypeModel = new BattleTypeModel();
        $battleType = $battleTypeModel->find($id);

        if (!$battleType) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Type de bataille non trouvé'
            ]);
        }

        // Supprimer le type de bataille
        if ($battleTypeModel->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Type de bataille supprimé avec succès'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Erreur lors de la suppression du type de bataille'
            ]);
        }
    }
}
