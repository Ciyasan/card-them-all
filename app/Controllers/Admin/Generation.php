<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Generation extends AdminController
{
    public function index()
    {
        $data = [
            'title' => 'Liste des Générations',
        ];
        return $this->render('admin/generation/index', $data);
    }

    public function save($id = null)
    {
        helper('medias');
        $gm = model("GenerationModel");
        $data = $this->request->getPost();

        // Gestion de l'upload du logo
        $logoFile = $this->request->getFile('logo');

        log_message('debug', 'Logo file présent: ' . ($logoFile ? 'oui' : 'non'));
        if ($logoFile) {
            log_message('debug', 'Logo file error: ' . $logoFile->getError());
            log_message('debug', 'Logo file isValid: ' . ($logoFile->isValid() ? 'oui' : 'non'));
            log_message('debug', 'Logo file hasMoved: ' . ($logoFile->hasMoved() ? 'oui' : 'non'));
            log_message('debug', 'Logo file name: ' . $logoFile->getName());
        }

        if ($id) {
            // Mise à jour
            if ($gm->update($id, $data)) {
                // Gérer l'upload du logo si un fichier est fourni
                if ($logoFile && $logoFile->isValid() && !$logoFile->hasMoved()) {
                    log_message('debug', 'Upload logo pour mise à jour generation ' . $id);

                    $mediaData = [
                        'entity_id' => $id,
                        'entity_type' => 'generation',
                        'title' => $data['name'] ?? 'Logo génération',
                        'alt' => $data['name'] ?? 'Logo génération'
                    ];

                    $result = upload_file(
                        $logoFile,
                        'generations',
                        url_title($data['name'] ?? 'generation', '-', true),
                        $mediaData,
                        false // Remplace l'ancien logo
                    );

                    log_message('debug', 'Résultat upload mise à jour: ' . json_encode($result));

                    if (is_array($result) && isset($result['status']) && $result['status'] === 'error') {
                        $this->error($result['message']);
                    }
                }
                $this->success('Génération mise à jour avec succès');
            } else {
                foreach ($gm->errors() as $error) {
                    $this->error($error);
                }
            }
        } else {
            // Création
            $generationId = $gm->insert($data, true);
            if ($generationId) {
                // Gérer l'upload du logo si un fichier est fourni
                log_message('debug', 'Generation ID créé: ' . $generationId);
                log_message('debug', 'Logo file valide: ' . ($logoFile && $logoFile->isValid() ? 'oui' : 'non'));

                if ($logoFile && $logoFile->isValid() && !$logoFile->hasMoved()) {
                    log_message('debug', 'Tentative upload logo pour generation ' . $generationId);

                    $mediaData = [
                        'entity_id' => $generationId,
                        'entity_type' => 'generation',
                        'title' => $data['name'] ?? 'Logo génération',
                        'alt' => $data['name'] ?? 'Logo génération'
                    ];

                    $result = upload_file(
                        $logoFile,
                        'generations',
                        url_title($data['name'] ?? 'generation', '-', true),
                        $mediaData,
                        false
                    );

                    log_message('debug', 'Résultat upload: ' . json_encode($result));

                    if (is_array($result) && isset($result['status']) && $result['status'] === 'error') {
                        $this->error($result['message']);
                    } else {
                        log_message('debug', 'Logo uploadé avec succès');
                    }
                }
                $this->success('Génération créée avec succès');
            } else {
                foreach ($gm->errors() as $error) {
                    $this->error($error);
                }
            }
        }
        return redirect()->to('admin/generation');
    }

    public function get($id)
    {
        $gm = model("GenerationModel");
        $mm = model("MediaModel");
        $generation = $gm->find($id);

        if (!$generation) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Génération non trouvée'
            ]);
        }

        // Récupérer l'URL du logo via MediaModel
        $logo = $mm->getEntityLogo($id, 'generation');
        $logoUrl = $logo ? $logo->file_path : null;

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'id' => $generation['id'],
                'name' => $generation['name'],
                'description' => $generation['description'] ?? null,
                'img_url' => $logoUrl
            ]
        ]);
    }

    public function deleteLogo($id)
    {
        $gm = model("GenerationModel");
        $mm = model("MediaModel");
        $generation = $gm->find($id);

        if (!$generation) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Génération non trouvée']);
        }

        if ($mm->hasEntityLogo($id, 'generation')) {
            $mm->deleteEntityLogo($id, 'generation');
            $this->success('Logo supprimé avec succès');
        } else {
            $this->error('Aucun logo à supprimer');
        }

        return redirect()->to('admin/generation');
    }

    public function delete($id)
    {
        $gm = model("GenerationModel");
        $mm = model("MediaModel");
        $generation = $gm->find($id);

        if (!$generation) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Génération non trouvée'
            ]);
        }

        // Supprimer le logo associé s'il existe
        if ($mm->hasEntityLogo($id, 'generation')) {
            $mm->deleteEntityLogo($id, 'generation');
        }

        // Supprimer la génération
        if ($gm->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Génération supprimée avec succès'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Erreur lors de la suppression de la génération'
            ]);
        }
    }
}
