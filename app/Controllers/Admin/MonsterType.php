<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class MonsterType extends AdminController
{

    public function index()
    {
        $alltypes =model('MonsterTypeModel')->getAllTypes();
        foreach($alltypes as & $type){
            $type['effectiveness'] = model('TypeEffectivenessModel')->getEffectivenessByAttackingId($type['id']);
        }   
        $data = [
            'title' => 'Liste des types de monstres',
            'alltypes' => $alltypes,
        
        ];
//        echo "<pre>";print_r($data);"</pre>";die;
        return $this->render('admin/types-monstres/index', $data);
    }

    public function form()
    {
        $data = [
            'title'    => 'Créer un type de monstre',
            'types' => model('MonsterTypeModel')->getAllTypes(),
        ];
        return $this->render('admin/types-monstres/form', $data);
    }

    public function edit($id)
    {
        $mtm = model('MonsterTypeModel');
        $type = $mtm->find($id);

        if (!$type) {
            $this->error('Type non trouvé.');
            return redirect()->to('/admin/types-monstres');
        }

        // Récupérer l'image associée
        $mediaModel = model('MediaModel');
        $media = $mediaModel->where('entity_type', 'monster_type')
                            ->where('entity_id', $id)
                            ->first();

        if ($media) {
            $type['logo'] = is_array($media) ? $media['file_path'] : $media->file_path;
        }

        // Récupérer les efficacités (forces et faiblesses)
        $effectivenessModel = model('TypeEffectivenessModel');

        $type['strengths'] = $effectivenessModel
            ->where('id_attacking_type', $id)
            ->where('multiplier', 1.5)
            ->findAll();

        $type['weaknesses'] = $effectivenessModel
            ->where('id_attacking_type', $id)
            ->where('multiplier', 0.5)
            ->findAll();

        $data = [
            'title' => 'Modifier un type de monstre',
            'type' => $type,
            'types' => $mtm->getAllTypes(),
        ];

        return $this->render('admin/types-monstres/form', $data);
    }
    public function insert()
    {
        $mtm = model('MonsterTypeModel');
        $mm  = model('MediaModel');
        $tem = model('TypeEffectivenessModel');

        // Validation
        $rules = [
            'name'  => 'required|max_length[255]|is_unique[monster_type.name]',
            'color' => 'required|regex_match[/^#[0-9A-Fa-f]{6}$/]',
            'image' => 'uploaded[image]|max_size[image,2048]|is_image[image]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Collecte des données
        $name  = (string) $this->request->getPost('name');
        $color = (string) $this->request->getPost('color');

        $strengths  = $this->request->getPost('strengths') ?? [];
        $weaknesses = $this->request->getPost('weaknesses') ?? [];

        $image = $this->request->getFile('image');

        try {
            // 1. Insert monster_type
            $typeId = $mtm->insert([
                'name'  => $name,
                'color' => $color,
            ], true);

            if (!$typeId) {
                $details = $mtm->errors();
                throw new \Exception('Insertion monster_type impossible' . (!empty($details) ? ' : ' . implode(' | ', $details) : ''));
            }

            // 2. Upload + insert media
            if (!$image || !$image->isValid() || $image->hasMoved()) {
                throw new \Exception('Image invalide.');
            }

            $uploadDir = FCPATH . 'uploads/types';
            if (!is_dir($uploadDir)) {
                if (!mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
                    throw new \Exception('Impossible de créer le dossier uploads/types.');
                }
            }

            $newName = $image->getRandomName();
            $image->move($uploadDir, $newName);

            $mm->insert([
                'entity_type' => 'monster_type',
                'entity_id'   => (int) $typeId,
                'file_path'   => 'uploads/types/' . $newName,
                'file_type'   => (string) $image->getClientMimeType(),
            ]);

            // 3. Insert type_effectiveness
            $tem->insertEffectiveness($typeId, $strengths, $weaknesses);

            $this->success('Type créé avec succès.');
            return redirect()->to('/admin/types-monstres');
        } catch (\Throwable $e) {
            log_message('error', 'MonsterType insert error: ' . $e->getMessage());
            $this->error('Erreur lors de la création: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }


    public function update()
    {
        $mtm = model('MonsterTypeModel');
        $mm  = model('MediaModel');
        $tem = model('TypeEffectivenessModel');

        $id = $this->request->getPost('id');

        if (!$id) {
            $this->error('ID manquant.');
            return redirect()->back()->withInput();
        }

        // Vérifier que le type existe
        $existingType = $mtm->find($id);
        if (!$existingType) {
            $this->error('Type non trouvé.');
            return redirect()->to('/admin/types-monstres');
        }

        // Validation (nom unique sauf pour le type actuel)
        $rules = [
            'name'  => "required|max_length[255]|is_unique[monster_type.name,id,{$id}]",
            'color' => 'required|regex_match[/^#[0-9A-Fa-f]{6}$/]',
        ];

        // Si une image est uploadée, on la valide
        $image = $this->request->getFile('image');
        if ($image && $image->isValid()) {
            $rules['image'] = 'max_size[image,2048]|is_image[image]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Collecte des données
        $name  = (string) $this->request->getPost('name');
        $color = (string) $this->request->getPost('color');

        $strengths  = $this->request->getPost('strengths') ?? [];
        $weaknesses = $this->request->getPost('weaknesses') ?? [];

        try {
            // 1. Mise à jour du type
            $mtm->update($id, [
                'name'  => $name,
                'color' => $color,
            ]);

            // 2. Gérer l'upload d'image si présente
            if ($image && $image->isValid() && !$image->hasMoved()) {
                $uploadDir = FCPATH . 'uploads/types';
                if (!is_dir($uploadDir)) {
                    if (!mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
                        throw new \Exception('Impossible de créer le dossier uploads/types.');
                    }
                }

                // Supprimer l'ancienne image
                $mm->deleteEntityLogo($id, 'monster_type');

                // Upload nouvelle image
                $newName = $image->getRandomName();
                $image->move($uploadDir, $newName);

                $mm->insert([
                    'entity_type' => 'monster_type',
                    'entity_id'   => (int) $id,
                    'file_path'   => 'uploads/types/' . $newName,
                    'file_type'   => (string) $image->getClientMimeType(),
                ]);
            }

            // 3. Supprimer et réinsérer les efficacités
            $tem->deleteByAttackingType($id);
            $tem->insertEffectiveness($id, $strengths, $weaknesses);

            $this->success('Type modifié avec succès.');
            return redirect()->to('/admin/types-monstres');
        } catch (\Throwable $e) {
            log_message('error', 'MonsterType update error: ' . $e->getMessage());
            $this->error('Erreur lors de la modification: ' . $e->getMessage());
            return redirect()->back()->withInput();
        }
    }

    public function delete()
    {
        // Récupérer l'ID depuis POST
        $id = $this->request->getPost('id');

        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID manquant.'
            ]);
        }

        $mtm = model('MonsterTypeModel');
        $mm  = model('MediaModel');
        $tem = model('TypeEffectivenessModel');

        $type = $mtm->find($id);

        if (!$type) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Type non trouvé.'
            ]);
        }

        try {
            // 1. Supprimer les efficacités liées (attaquant et défenseur)
            $tem->deleteByType($id);

            // 2. Supprimer l'image associée
            $mm->deleteEntityLogo($id, 'monster_type');

            // 3. Supprimer le type
            $mtm->delete($id);

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Type supprimé avec succès.'
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'MonsterType delete error: ' . $e->getMessage());
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
            ]);
        }
    }
}