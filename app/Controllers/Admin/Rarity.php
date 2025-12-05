<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Rarity extends AdminController
{
    protected $breadcrumb = [['text' => 'Dashboard', 'url' => '/admin/dashboard']];

    public function index()
    {
        $data = [
            'title' => 'Liste des raretés',
        ];
        $this->addBreadcrumb('Raretés', '');
        return $this->render('admin/rarity/index', $data);
    }

    /**
     * Crée une nouvelle rareté
     */
    public function insert()
    {
        $rm = model("RarityModel");

        // Validation côté contrôleur
        $rules = [
            'name' => 'required|max_length[255]|is_unique[rarity.name]',
            'drop_rate' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[1]',
            'color_background' => 'required|max_length[7]|regex_match[/^#[0-9A-Fa-f]{6}$/]'
        ];

        $messages = [
            'name' => [
                'required' => 'Le nom est obligatoire.',
                'max_length' => 'Le nom ne peut pas dépasser 255 caractères.',
                'is_unique' => 'Ce nom existe déjà.'
            ],
            'drop_rate' => [
                'required' => 'Le taux de drop est obligatoire.',
                'decimal' => 'Le taux de drop doit être un nombre décimal.',
                'greater_than_equal_to' => 'Le taux de drop doit être supérieur ou égal à 0.',
                'less_than_equal_to' => 'Le taux de drop doit être inférieur ou égal à 1.'
            ],
            'color_background' => [
                'required' => 'La couleur est obligatoire.',
                'max_length' => 'La couleur ne peut pas dépasser 7 caractères.',
                'regex_match' => 'La couleur doit être au format hexadécimal (#000000).'
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            foreach ($this->validator->getErrors() as $error) {
                $this->error($error);
            }
            return redirect()->back()->withInput();
        }

        $data = $this->request->getPost();

        if ($rm->insert($data)) {
            $this->success('Rareté ajoutée avec succès');
        } else {
            foreach ($rm->errors() as $error) {
                $this->error($error);
            }
        }

        return $this->redirect('/admin/rarity');
    }

    /**
     * Met à jour une rareté existante
     */
    public function update()
    {
        // Vérifier que c'est une requête AJAX
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Requête non autorisée'
            ]);
        }

        $rm = model('RarityModel');
        $data = $this->request->getPost();
        $id = $data['id'] ?? null;

        // Vérifier que l'ID est présent
        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID manquant'
            ]);
        }

        // Vérifier que la rareté existe
        $existingRarity = $rm->find($id);
        if (!$existingRarity) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Rareté non trouvée'
            ]);
        }

        // Validation avec exclusion de l'ID actuel pour is_unique
        $rules = [
            'name' => "required|max_length[255]|is_unique[rarity.name,id,{$id}]",
            'drop_rate' => 'required|decimal|greater_than_equal_to[0]|less_than_equal_to[1]',
            'color_background' => 'required|max_length[7]|regex_match[/^#[0-9A-Fa-f]{6}$/]'
        ];

        $messages = [
            'name' => [
                'required' => 'Le nom est obligatoire.',
                'max_length' => 'Le nom ne peut pas dépasser 255 caractères.',
                'is_unique' => 'Ce nom existe déjà.'
            ],
            'drop_rate' => [
                'required' => 'Le taux de drop est obligatoire.',
                'decimal' => 'Le taux de drop doit être un nombre décimal.',
                'greater_than_equal_to' => 'Le taux de drop doit être supérieur ou égal à 0.',
                'less_than_equal_to' => 'Le taux de drop doit être inférieur ou égal à 1.'
            ],
            'color_background' => [
                'required' => 'La couleur est obligatoire.',
                'max_length' => 'La couleur ne peut pas dépasser 7 caractères.',
                'regex_match' => 'La couleur doit être au format hexadécimal (#000000).'
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $this->validator->getErrors()
            ]);
        }

        // Retirer l'ID des données à mettre à jour
        unset($data['id']);

        // Mise à jour
        if ($rm->update($id, $data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'La rareté a été modifiée avec succès !'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => $rm->errors()
            ]);
        }
    }

    /**
     * Supprime une rareté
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

        $rm = model('RarityModel');
        $id = $this->request->getPost('id');

        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID manquant'
            ]);
        }

        // Vérifier que la rareté existe
        $rarity = $rm->find($id);
        if (!$rarity) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Rareté non trouvée'
            ]);
        }

        // Vérifier qu'aucun monstre n'utilise cette rareté
        $monsterModel = model('MonsterModel');
        $monstersWithRarity = $monsterModel->where('id_rarity', $id)->countAllResults();

        if ($monstersWithRarity > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "Impossible de supprimer cette rareté car {$monstersWithRarity} monstre(s) l'utilise(nt)."
            ]);
        }

        // Suppression
        if ($rm->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'La rareté a été supprimée avec succès !'
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => $rm->errors() ?: 'Erreur lors de la suppression'
            ]);
        }
    }
}