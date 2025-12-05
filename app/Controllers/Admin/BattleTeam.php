<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BattleTeamModel;
use App\Models\BattlingMonsterModel;
use App\Models\UserModel;
use App\Models\MonsterModel;
use CodeIgniter\HTTP\ResponseInterface;

class BattleTeam extends AdminController
{
    protected $battleTeamModel;
    protected $battlingMonsterModel;
    protected $userModel;
    protected $monsterModel;
    protected $menu = 'battle-teams';
    protected $breadcrumb = [['text' => 'Dashboard', 'url' => '/admin/dashboard']];

    public function __construct()
    {
        $this->battleTeamModel = new BattleTeamModel();
        $this->battlingMonsterModel = new BattlingMonsterModel();
        $this->userModel = new UserModel();
        $this->monsterModel = new MonsterModel();
    }

    /**
     * Affiche la liste de toutes les équipes de bataille
     * Les données sont chargées via AJAX avec DataTables
     */
    public function index()
    {
        $this->addBreadcrumb('Équipes de Bataille', '');

        $users = $this->userModel->findAll();
        $monsters = $this->monsterModel->findAll();

        $data = [
            'title' => 'Liste des Équipes de Bataille',
            'users' => $users,
            'monsters' => $monsters,
        ];

        return $this->render('admin/battle-team/index', $data);
    }

    /**
     * Enregistre ou met à jour une équipe de bataille avec ses monstres
     *
     * @param int|null $id ID de l'équipe (null pour création)
     */
    public function save($id = null)
    {
        try {
            // Récupérer les données du formulaire
            $data = [
                'name' => $this->request->getPost('name'),
                'id_user' => $this->request->getPost('id_user'),
            ];

            $monsters = $this->request->getPost('monsters') ?? [];

            // Validation
            $validation = \Config\Services::validation();
            $validation->setRules([
                'name' => 'required|max_length[255]',
                'id_user' => 'required|is_natural_no_zero',
            ]);

            if (!$validation->run($data)) {
                session()->setFlashdata('errors', $validation->getErrors());
                return redirect()->back()->withInput();
            }

            if ($id) {
                // Mise à jour
                if (!$this->battleTeamModel->update($id, $data)) {
                    throw new \Exception('Erreur lors de la mise à jour de l\'équipe de bataille.');
                }
                $teamId = $id;
                $message = 'Équipe de bataille mise à jour avec succès.';

                // Supprimer les anciens monstres et ajouter les nouveaux
                $this->battlingMonsterModel->deleteByTeam($id);
                $this->battlingMonsterModel->addMonstersToTeam($teamId, $monsters);
            } else {
                // Création
                $teamId = $this->battleTeamModel->insert($data, true);
                if (!$teamId) {
                    throw new \Exception('Erreur lors de la création de l\'équipe de bataille.');
                }
                $message = 'Équipe de bataille créée avec succès.';

                // Ajouter les monstres
                $this->battlingMonsterModel->addMonstersToTeam($teamId, $monsters);
            }

            $this->success($message);
            return $this->redirect('/admin/equipe-bataille');
        } catch (\Exception $e) {
            $this->error($e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Supprime une équipe de bataille et toutes ses données associées
     * Supporte les requêtes AJAX (retourne du JSON) ou les requêtes normales (redirection)
     */
    public function delete($id = null)
    {
        // Récupérer l'ID depuis l'URL ou le POST
        if ($id === null) {
            $id = $this->request->getPost('id');
        }

        if (!$id) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'ID de l\'équipe manquant.'
                ]);
            }
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Vérifier que l'équipe existe
        $team = $this->battleTeamModel->find($id);

        if (!$team) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Équipe de bataille non trouvée.'
                ]);
            }
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        try {
            // Supprimer d'abord les monstres associés
            $this->battlingMonsterModel->deleteByTeam($id);
            
            // Puis supprimer l'équipe
            $this->battleTeamModel->delete($id);

            // Si requête AJAX, retourner JSON
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Équipe de bataille supprimée avec succès.'
                ]);
            }

            // Sinon, redirection classique
            $this->success('Équipe de bataille supprimée avec succès.');
            return $this->redirect('/admin/equipe-bataille');
        } catch (\Exception $e) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
                ]);
            }

            $this->error('Erreur lors de la suppression: ' . $e->getMessage());
            return $this->redirect('/admin/equipe-bataille');
        }
    }
}
