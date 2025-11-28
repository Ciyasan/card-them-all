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
}
