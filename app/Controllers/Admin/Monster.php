<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MonsterModel;
use App\Models\MediaModel;
use App\Models\RarityModel;
use App\Models\MonsterTypeModel;
use CodeIgniter\HTTP\ResponseInterface;

class Monster extends AdminController
{
    protected $monsterModel;
    protected $mediaModel;
    protected $rarityModel;
    protected $monsterTypeModel;
    protected $menu = 'monsters';
    protected $breadcrumb = [['text' => 'Dashboard', 'url' => '/admin/dashboard']];

    public function __construct()
    {
        $this->monsterModel = new MonsterModel();
        $this->mediaModel = new MediaModel();
        $this->rarityModel = new RarityModel();
        $this->monsterTypeModel = new MonsterTypeModel();
    }


    /**
     * Affiche la liste de tous les monstres
     * Les données sont chargées via AJAX avec DataTables
     */
    public function index()
    {
        $data = [
            'title' => 'Gestion des monstres',
        ];
        $this->addBreadcrumb('Monstres', '');
        return $this->render('admin/monsters/index', $data);
    }

    /**
     * Affiche le formulaire de création ou d'édition d'un monstre
     *
     * @param int|null $id ID du monstre (null pour création)
     */
    public function form($id = null)
    {
        $this->addBreadcrumb('Monstres', '/admin/monsters');
        $monster = null;

        // Si un ID est fourni, récupérer l'utilisateur pour édition
        if ($id !== null) {
            $this->addBreadcrumb('Modifier le monstre');
            $monster = $this->monsterModel->find($id);

            if (!$monster) {
                throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
            }
        } else {
            $this->addBreadcrumb('Ajouter un monstre');
        }

        // Récupérer les données nécessaires pour les select
        $rarities = $this->rarityModel->findAll();
        $types = $this->monsterTypeModel->findAll();
        $monsters = $this->monsterModel->findAll();

        $data = [
            'page_title'  => $id ? 'Modifier le monstre' : 'Créer un monstre',
            'monster'     => $monster,
            'rarities'    => $rarities,
            'types'       => $types,
            'monsters'    => $monsters,
            'groups'      => get_auth_groups(),
        ];

        return $this->render('admin/monsters/form', $data);
    }

    /**
     * Enregistre ou met à jour un monstre avec son avatar
     *
     * @param int|null $id ID du monstre (null pour création)
     */
    public function save($id = null)
    {
        helper('medias');

        try {
            // Récupérer les données du formulaire
            $data = [
                'name' => $this->request->getPost('name'),
                'id_rarity' => $this->request->getPost('rarity'),
                'id_type' => $this->request->getPost('type'),
                'attack_power' => $this->request->getPost('attack_power'),
                'health_points' => $this->request->getPost('health_points'),
                'evolution_stage' => $this->request->getPost('evolution_stage'),
                'description' => $this->request->getPost('description'),
            ];

            // Validation
            $validation = \Config\Services::validation();
            $validation->setRules([
                'name' => 'required|max_length[255]',
                'id_rarity' => 'required|is_natural_no_zero',
                'id_type' => 'required|is_natural_no_zero',
                'attack_power' => 'required|integer|greater_than_equal_to[0]',
                'health_points' => 'required|integer|greater_than_equal_to[0]',
                'evolution_stage' => 'required|integer|in_list[0,1,2,3]',
            ]);

            if (!$validation->run($data)) {
                session()->setFlashdata('errors', $validation->getErrors());
                return redirect()->back()->withInput();
            }

            // Mise à jour ou création
            if ($id) {
                // Mise à jour
                if (!$this->monsterModel->update($id, $data)) {
                    throw new \Exception('Erreur lors de la mise à jour du monstre.');
                }
                $monsterId = $id;
                $message = 'Monstre mis à jour avec succès.';
            } else {
                // Création
                $monsterId = $this->monsterModel->insert($data, true);
                if (!$monsterId) {
                    throw new \Exception('Erreur lors de la création du monstre.');
                }
                $message = 'Monstre créé avec succès.';
            }

            // Gestion de l'avatar
            $avatarFile = $this->request->getFile('avatar');
            
            log_message('debug', 'Avatar file présent: ' . ($avatarFile ? 'oui' : 'non'));
            if ($avatarFile) {
                log_message('debug', 'Avatar file error: ' . $avatarFile->getError());
                log_message('debug', 'Avatar file isValid: ' . ($avatarFile->isValid() ? 'oui' : 'non'));
                log_message('debug', 'Avatar file hasMoved: ' . ($avatarFile->hasMoved() ? 'oui' : 'non'));
                log_message('debug', 'Avatar file name: ' . $avatarFile->getName());
            }
            
            if ($avatarFile && $avatarFile->isValid() && !$avatarFile->hasMoved()) {
                log_message('debug', 'Upload avatar pour monstre ' . $monsterId);
                
                $mediaData = [
                    'entity_id' => $monsterId,
                    'entity_type' => 'monster',
                    'title' => $data['name'] ?? 'Avatar monstre',
                    'alt' => $data['name'] ?? 'Avatar monstre'
                ];

                $result = upload_file(
                    $avatarFile,
                    'monsters',
                    url_title($data['name'] ?? 'monster', '-', true),
                    $mediaData,
                    false // Remplace l'ancien avatar
                );

                log_message('debug', 'Résultat upload: ' . json_encode($result));

                if (is_array($result) && isset($result['status']) && $result['status'] === 'error') {
                    $this->warning('Monstre enregistré mais erreur lors de l\'upload de l\'avatar: ' . $result['message']);
                } else {
                    log_message('debug', 'Avatar uploadé avec succès');
                }
            }

            $this->success($message);
            return $this->redirect('/admin/monstres');

        } catch (\Exception $e) {
            $this->error($e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Supprime un monstre et toutes ses données associées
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
                    'message' => 'ID du monstre manquant.'
                ]);
            }
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Vérifier que le monstre existe
        $monster = $this->monsterModel->find($id);

        if (!$monster) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Monstre non trouvé.'
                ]);
            }
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        try {
            // Supprimer l'avatar si existe
            if ($monster->hasAvatar()) {
                $monster->deleteAvatar();
            }

            // Supprimer le monstre
            $this->monsterModel->delete($id);

            // Si requête AJAX, retourner JSON
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Monstre supprimé avec succès.'
                ]);
            }

            // Sinon, redirection classique
            $this->success('Monstre supprimé avec succès.');
            return $this->redirect('/admin/monstres');

        } catch (\Exception $e) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
                ]);
            }

            $this->error('Erreur lors de la suppression: ' . $e->getMessage());
            return $this->redirect('/admin/monstres');
        }
    }

    /**
     * Supprime uniquement l'avatar d'un monstre (appelé en AJAX)
     */
    public function deleteAvatar($id)
    {
        // Vérifier que le monstre existe
        $monster = $this->monsterModel->find($id);

        if (!$monster) {
            return $this->response->setJSON(['success' => false, 'message' => 'Monstre non trouvé.']);
        }

        // Supprimer l'avatar
        if ($monster->hasAvatar()) {
            if ($monster->deleteAvatar()) {
                return $this->response->setJSON(['success' => true, 'message' => 'Avatar supprimé avec succès.']);
            }
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Aucun avatar à supprimer ou erreur lors de la suppression.']);
    }
}
