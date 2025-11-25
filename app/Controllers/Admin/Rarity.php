<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Rarity extends AdminController
{
        public function index()
    {
        $data = [
            'title' => 'Liste des raretés',
        ];
        return $this->render('admin/rarity/index', $data);
    }

    public function insert()
    {
        $rm = model("RarityModel");
        $data = $this->request->getPost();
        if ($rm->insert($data)) {
            $this->success('Rareté ajouté avec succes');
        } else {
            foreach ($rm->errors() as $error) {
                $this->error($error);
            }
        }
        return redirect()->to('admin/rarity');
    }
    public function update() {
        $rm = model('RarityModel');
        $data = $this->request->getPost();
        $id = $data['id'];
        unset($data['id']);
        if ($rm->update($id, $data)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => "La rareté à été modifié avec succés !",
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => $rm->errors(),
            ]);
        }
    }

    public function delete() {
        $rm = model('RarityModel');
        $id = $this->request->getPost('id');
        if ($rm->delete($id)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => "Le mot clé à été supprimé avec succés !",
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => $rm->errors(),
            ]);
        }
    }
}
