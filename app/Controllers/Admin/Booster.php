<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BoosterModel;
use App\Models\BoosterContentModel;
use App\Models\GenerationModel;
use App\Models\MonsterModel;
use CodeIgniter\HTTP\ResponseInterface;

class Booster extends AdminController
{
  protected $boosterModel;
  protected $boosterContentModel;
  protected $generationModel;
  protected $monsterModel;
  protected $menu = 'boosters';
  protected $breadcrumb = [['text' => 'Dashboard', 'url' => '/admin/dashboard']];

  public function __construct()
  {
    $this->boosterModel = new BoosterModel();
    $this->boosterContentModel = new BoosterContentModel();
    $this->generationModel = new GenerationModel();
    $this->monsterModel = new MonsterModel();
  }

  /**
   * Affiche la liste de tous les boosters
   * Les données sont chargées via AJAX avec DataTables
   */
  public function index()
  {
    $this->addBreadcrumb('Boosters', '');

    $data = [
      'title' => 'Gestion des Boosters',
    ];

    return $this->render('admin/booster/index', $data);
  }

  /**
   * Affiche le formulaire de création ou d'édition d'un booster
   *
   * @param int|null $id ID du booster (null pour création)
   */
  public function form($id = null)
  {
    $this->addBreadcrumb('Boosters', '/admin/boosters');
    $booster = null;

    if ($id !== null) {
      $this->addBreadcrumb('Modifier le booster');
      $booster = $this->boosterModel->getBoosterWithMonsters($id);

      if (!$booster) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
      }
    } else {
      $this->addBreadcrumb('Ajouter un booster');
    }

    $generations = $this->generationModel->findAll();
    $monsters = $this->monsterModel->findAll();

    $data = [
      'page_title'  => $id ? 'Modifier le booster' : 'Créer un booster',
      'booster'     => $booster,
      'generations' => $generations,
      'monsters'    => $monsters,
    ];

    return $this->render('admin/booster/form', $data);
  }

  /**
   * Enregistre ou met à jour un booster avec ses monstres
   *
   * @param int|null $id ID du booster (null pour création)
   */
  public function save($id = null)
  {
    try {
      $data = [
        'name' => $this->request->getPost('name'),
        'monster_quantity' => $this->request->getPost('monster_quantity'),
        'base_booster_cost' => $this->request->getPost('base_booster_cost'),
        'description' => $this->request->getPost('description'),
        'id_generation' => $this->request->getPost('id_generation'),
      ];

      $monsters = $this->request->getPost('monsters') ?? [];

      $validation = \Config\Services::validation();
      $validation->setRules([
        'name' => 'required|max_length[255]',
        'monster_quantity' => 'required|is_natural_no_zero',
        'base_booster_cost' => 'required|is_natural_no_zero',
        'id_generation' => 'required|is_natural_no_zero',
      ]);

      if (!$validation->run($data)) {
        session()->setFlashdata('errors', $validation->getErrors());
        return redirect()->back()->withInput();
      }

      if ($id) {
        if (!$this->boosterModel->update($id, $data)) {
          throw new \Exception('Erreur lors de la mise à jour du booster.');
        }
        $boosterId = $id;
        $message = 'Booster mis à jour avec succès.';

        $this->boosterContentModel->deleteByBooster($id);
        $this->boosterContentModel->addMonstersToBooster($boosterId, $monsters);
      } else {
        $boosterId = $this->boosterModel->insert($data, true);
        if (!$boosterId) {
          throw new \Exception('Erreur lors de la création du booster.');
        }
        $message = 'Booster créé avec succès.';

        $this->boosterContentModel->addMonstersToBooster($boosterId, $monsters);
      }

      $this->success($message);
      return $this->redirect('/admin/boosters');
    } catch (\Exception $e) {
      $this->error($e->getMessage());
      return redirect()->back()->withInput();
    }
  }

  /**
   * Supprime un booster et toutes ses données associées
   * Supporte les requêtes AJAX (retourne du JSON) ou les requêtes normales (redirection)
   */
  public function delete($id = null)
  {
    if ($id === null) {
      $id = $this->request->getPost('id');
    }

    if (!$id) {
      if ($this->request->isAJAX()) {
        return $this->response->setJSON([
          'success' => false,
          'message' => 'ID du booster manquant.'
        ]);
      }
      throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    $booster = $this->boosterModel->find($id);

    if (!$booster) {
      if ($this->request->isAJAX()) {
        return $this->response->setJSON([
          'success' => false,
          'message' => 'Booster non trouvé.'
        ]);
      }
      throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    try {
      $this->boosterContentModel->deleteByBooster($id);
      $this->boosterModel->delete($id);
      if ($this->request->isAJAX()) {
        return $this->response->setJSON([
          'success' => true,
          'message' => 'Booster supprimé avec succès.'
        ]);
      }
      $this->success('Booster supprimé avec succès.');
      return $this->redirect('/admin/boosters');
    } catch (\Exception $e) {
      if ($this->request->isAJAX()) {
        return $this->response->setJSON([
          'success' => false,
          'message' => 'Erreur lors de la suppression: ' . $e->getMessage()
        ]);
      }
      $this->error('Erreur lors de la suppression: ' . $e->getMessage());
      return $this->redirect('/admin/boosters');
    }
  }
}
