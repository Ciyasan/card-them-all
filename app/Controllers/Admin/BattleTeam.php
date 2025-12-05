<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class BattleTeam extends AdminController
{
    public function index()
    {
        $um = model("UserModel");
        $users = $um->findAll();

        $data = [
            'title' => 'Liste des Équipes de Bataille',
            'users' => $users,
        ];
        return $this->render('admin/battle-team/index', $data);
    }

    public function save($id = null)
    {
        $btm = model("BattleTeamModel");
        $data = $this->request->getPost();

        if ($id) {
            // Mise à jour
            if ($btm->update($id, $data)) {
                return $this->success('Équipe de bataille mise à jour avec succès.', '/admin/equipe-bataille');
            } else {
                return $this->error('Erreur lors de la mise à jour de l\'équipe de bataille.');
            }
        } else {
            // Création
            $newId = $btm->insert($data);
            if ($newId) {
                return $this->success('Équipe de bataille créée avec succès.', '/admin/equipe-bataille');
            } else {
                return $this->error('Erreur lors de la création de l\'équipe de bataille.');
            }
        }
    }

    public function delete($id)
    {
        $btm = model("BattleTeamModel");

        if ($btm->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Équipe de bataille supprimée avec succès.'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Erreur lors de la suppression de l\'équipe de bataille.'
            ]);
        }
    }
}
