<?php

namespace Tests\Feature\Controllers;

use App\Entities\User;
use App\Models\MonsterCollectionModel;
use App\Models\UserModel;
use CodeIgniter\Shield\Test\AuthenticationTesting;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class MonsterCollectionControllerTest extends CIUnitTestCase
{
  use FeatureTestTrait;
  use DatabaseTestTrait;
  use AuthenticationTesting;

  protected $migrate   = true;
  protected $refresh   = true;
  protected $DBGroup   = 'tests';
  protected $namespace = 'Tests\Support';
  protected $seed      = 'Tests\Support\Database\Seeds\MonsterTestSeeder';

  private User $adminUser;

  protected function setUp(): void
  {
    parent::setUp();

    $userModel = model(UserModel::class);
    $user      = new User(['username' => 'admin_test', 'active' => 1]);
    $userModel->save($user);

    $this->adminUser = $userModel->findById($userModel->getInsertID());
    $this->adminUser->addGroup('admin');
  }

  // Test de la page d'accueil des collections de monstres
  public function testIndex()
  {
    $this->actingAs($this->adminUser);

    $result = $this->get('/admin/collections-monstres');

    $result->assertOK();
    $result->assertSee('Liste des collections de monstres');
    $result->assertSeeElement('#monstercollection');
    $result->assertSee('Quantité');
  }
}
