<?php
// app/Controllers/Admin/MonsterType.php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class MonsterType extends AdminController
{
    protected $breadcrumb = [['text' => 'Dashboard', 'url' => '/admin/dashboard']];

    public function index()
    {
        $data = [
            'title' => 'Liste des types de monstres',
        ];
        $this->addBreadcrumb('Types de monstres', '');
        return $this->render('admin/types-monstres/index', $data);
    }

    /**
     * Récupère les détails d'un type avec ses efficacités (AJAX)
     */
    public function get($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Requête non autorisée'
            ]);
        }

        $mtm = model('MonsterTypeModel');
        $mm = model('MediaModel');

        $type = $mtm->getTypeWithEffectiveness($id);

        if (!$type) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Type non trouvé'
            ]);
        }

        // Récupérer l'image
        $logo = $mm->getEntityLogo($id, 'monster_type');
        $type['image_url'] = $logo ? $logo->file_path : null;

        return $this->response->setJSON([
            'success' => true,
            'data' => $type
        ]);
    }

    /**
     * Affiche la page de modification avec les efficacités
     */
    public function edit($id)
    {
        $mtm = model('MonsterTypeModel');
        $type = $mtm->getTypeWithEffectiveness($id);

        if (!$type) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Récupérer tous les types pour les selects
        $allTypes = $mtm->findAll();

        $data = [
            'title' => 'Modifier le type : ' . $type['name'],
            'type' => $type,
            'all_types' => $allTypes
        ];

        $this->addBreadcrumb('Types de monstres', '/admin/types-monstres');
        $this->addBreadcrumb('Modifier', '');

        return $this->render('admin/types-monstres/edit', $data);
    }

    /**
     * Sauvegarde les efficacités d'un type (AJAX)
     */
    public function saveEffectiveness($typeId)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Requête non autorisée'
            ]);
        }

        $tem = model('TypeEffectivenessModel');
        $data = $this->request->getJSON(true);

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Supprimer les anciennes efficacités pour ce type
            $db->table('type_effectiveness')
                ->where('id_attacking_type', $typeId)
                ->orWhere('id_defending_type', $typeId)
                ->delete();

            // Insérer les nouvelles efficacités
            if (!empty($data['effectiveness'])) {
                foreach ($data['effectiveness'] as $eff) {
                    $db->table('type_effectiveness')->insert([
                        'id_attacking_type' => $eff['attacking_type'],
                        'id_defending_type' => $eff['defending_type'],
                        'multiplier' => $eff['multiplier']
                    ]);
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Erreur lors de la sauvegarde'
                ]);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Efficacités sauvegardées avec succès'
            ]);

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Erreur saveEffectiveness: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Supprime un type de monstre
     */
    public function delete($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Requête non autorisée'
            ]);
        }

        $mtm = model('MonsterTypeModel');
        $mm = model('MediaModel');
        $monsterModel = model('MonsterModel');

        $type = $mtm->find($id);

        if (!$type) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Type non trouvé'
            ]);
        }

        // Vérifier qu'aucun monstre n'utilise ce type
        $monstersWithType = $monsterModel->where('id_type', $id)->countAllResults();

        if ($monstersWithType > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Impossible de supprimer ce type car {$monstersWithType} monstre(s) l'utilise(nt)."
            ]);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Supprimer l'image si elle existe
            if ($mm->hasEntityLogo($id, 'monster_type')) {
                $mm->deleteEntityLogo($id, 'monster_type');
            }

            // Supprimer les efficacités liées (CASCADE devrait le faire, mais on force)
            $db->table('type_effectiveness')
                ->where('id_attacking_type', $id)
                ->orWhere('id_defending_type', $id)
                ->delete();

            // Supprimer le type
            $mtm->delete($id);

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Erreur lors de la suppression'
                ]);
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Type supprimé avec succès'
            ]);

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Erreur delete type: ' . $e->getMessage());

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Erreur: ' . $e->getMessage()
            ]);
        }
    }
    ### 3. **Mettre à jour le Contrôleur avec les méthodes create, store et update**

    public function create()
    {
        $mtm = model('MonsterTypeModel');
        $allTypes = $mtm->findAll();

        $data = [
            'title' => 'Créer un type de monstre',
            'all_types' => $allTypes
        ];

        $this->addBreadcrumb('Types de monstres', '/admin/types-monstres');
        $this->addBreadcrumb('Créer', '');

        return $this->render('admin/types-monstres/create', $data);
    }

    /**
     * Enregistre un nouveau type
     */
    public function store()
    {
        helper('medias');
        $mtm = model('MonsterTypeModel');

        // Validation
        $rules = [
            'name' => 'required|max_length[255]|is_unique[monster_type.name]',
            'color' => 'required|max_length[7]|regex_match[/^#[0-9A-Fa-f]{6}$/]',
            'image' => 'permit_empty|max_size[image,2048]|is_image[image]'
        ];

        if (!$this->validate($rules)) {
            foreach ($this->validator->getErrors() as $error) {
                $this->error($error);
            }
            return redirect()->back()->withInput();
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'color' => $this->request->getPost('color')
        ];

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Créer le type
            $typeId = $mtm->insert($data, true);

            if (!$typeId) {
                throw new \Exception('Erreur lors de la création du type');
            }

            // Gérer l'upload de l'image
            $imageFile = $this->request->getFile('image');
            if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
                $mediaData = [
                    'entity_id' => $typeId,
                    'entity_type' => 'monster_type',
                    'title' => $data['name'],
                    'alt' => $data['name']
                ];

                $result = upload_file(
                    $imageFile,
                    'types-monstress',
                    url_title($data['name'], '-', true),
                    $mediaData,
                    false
                );

                if (is_array($result) && isset($result['status']) && $result['status'] === 'error') {
                    $this->error($result['message']);
                }
            }

            // Sauvegarder les efficacités en attaque
            $attackingEff = $this->request->getPost('attacking_effectiveness');
            if ($attackingEff) {
                foreach ($attackingEff as $eff) {
                    if (!empty($eff['defending_type']) && !empty($eff['multiplier'])) {
                        $db->table('type_effectiveness')->insert([
                            'id_attacking_type' => $typeId,
                            'id_defending_type' => $eff['defending_type'],
                            'multiplier' => $eff['multiplier']
                        ]);
                    }
                }
            }

            // Sauvegarder les efficacités en défense
            $defendingEff = $this->request->getPost('defending_effectiveness');
            if ($defendingEff) {
                foreach ($defendingEff as $eff) {
                    if (!empty($eff['attacking_type']) && !empty($eff['multiplier'])) {
                        $db->table('type_effectiveness')->insert([
                            'id_attacking_type' => $eff['attacking_type'],
                            'id_defending_type' => $typeId,
                            'multiplier' => $eff['multiplier']
                        ]);
                    }
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Erreur lors de la transaction');
            }

            $this->success('Type créé avec succès');
            return redirect()->to('admin/types-monstres');

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Erreur store type: ' . $e->getMessage());
            $this->error('Erreur : ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Met à jour un type existant
     */
    public function update($id)
    {
        helper('medias');
        $mtm = model('MonsterTypeModel');
        $mm = model('MediaModel');

        $type = $mtm->find($id);
        if (!$type) {
            $this->error('Type non trouvé');
            return redirect()->to('admin/types-monstres');
        }

        // Validation
        $rules = [
            'name' => "required|max_length[255]|is_unique[monster_type.name,id,{$id}]",
            'color' => 'required|max_length[7]|regex_match[/^#[0-9A-Fa-f]{6}$/]',
            'image' => 'permit_empty|max_size[image,2048]|is_image[image]'
        ];

        if (!$this->validate($rules)) {
            foreach ($this->validator->getErrors() as $error) {
                $this->error($error);
            }
            return redirect()->back()->withInput();
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'color' => $this->request->getPost('color')
        ];

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Mettre à jour le type
            if (!$mtm->update($id, $data)) {
                throw new \Exception('Erreur lors de la mise à jour du type');
            }

            // Gérer l'upload de l'image
            $imageFile = $this->request->getFile('image');
            if ($imageFile && $imageFile->isValid() && !$imageFile->hasMoved()) {
                $mediaData = [
                    'entity_id' => $id,
                    'entity_type' => 'monster_type',
                    'title' => $data['name'],
                    'alt' => $data['name']
                ];

                $result = upload_file(
                    $imageFile,
                    'types-monstress',
                    url_title($data['name'], '-', true),
                    $mediaData,
                    false
                );

                if (is_array($result) && isset($result['status']) && $result['status'] === 'error') {
                    $this->error($result['message']);
                }
            }

            // Supprimer les anciennes efficacités
            $db->table('type_effectiveness')
               ->where('id_attacking_type', $id)
               ->orWhere('id_defending_type', $id)
               ->delete();

            // Sauvegarder les nouvelles efficacités en attaque
            $attackingEff = $this->request->getPost('attacking_effectiveness');
            if ($attackingEff) {
                foreach ($attackingEff as $eff) {
                    if (!empty($eff['defending_type']) && !empty($eff['multiplier'])) {
                        $db->table('type_effectiveness')->insert([
                            'id_attacking_type' => $id,
                            'id_defending_type' => $eff['defending_type'],
                            'multiplier' => $eff['multiplier']
                        ]);
                    }
                }
            }

            // Sauvegarder les nouvelles efficacités en défense
            $defendingEff = $this->request->getPost('defending_effectiveness');
            if ($defendingEff) {
                foreach ($defendingEff as $eff) {
                    if (!empty($eff['attacking_type']) && !empty($eff['multiplier'])) {
                        $db->table('type_effectiveness')->insert([
                            'id_attacking_type' => $eff['attacking_type'],
                            'id_defending_type' => $id,
                            'multiplier' => $eff['multiplier']
                        ]);
                    }
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                throw new \Exception('Erreur lors de la transaction');
            }

            $this->success('Type mis à jour avec succès');
            return redirect()->to('admin/types-monstres');

        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Erreur update type: ' . $e->getMessage());
            $this->error('Erreur : ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    /**
     * Supprime l'image d'un type (AJAX)
     */
    public function deleteImage($id)
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Requête non autorisée'
            ]);
        }

        $mm = model('MediaModel');

        if ($mm->hasEntityLogo($id, 'monster_type')) {
            if ($mm->deleteEntityLogo($id, 'monster_type')) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Image supprimée avec succès'
                ]);
            }
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Aucune image à supprimer'
        ]);
    }
}