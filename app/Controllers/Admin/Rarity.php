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
        return $this->index();
    }
}
