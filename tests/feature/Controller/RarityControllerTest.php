<?php

namespace Tests\Feature\Controllers;

use App\Entities\User;
use App\Models\UserModel;
use CodeIgniter\Shield\Test\AuthenticationTesting;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;
use CodeIgniter\Test\DatabaseTestTrait;

final class RarityControllerTest extends CIUnitTestCase
{
  use FeatureTestTrait;
  use DatabaseTestTrait;
  use AuthenticationTesting;

  protected $migrate   = true;
  protected $refresh   = true;
  protected $DBGroup   = 'tests';
  protected $namespace = 'Tests\Support';
  protected $seed      = 'Tests\Support\Database\Seeds\RarityTestSeeder';

  private User $adminUser;

  protected function setUp(): void
  {
    parent::setUp();

    // Créer un utilisateur admin pour les tests
    $userModel = model(UserModel::class);
    $user      = new User(['username' => 'admin_test', 'active' => 1]);
    $userModel->save($user);

    $this->adminUser = $userModel->findById($userModel->getInsertID());
    $this->adminUser->addGroup('admin');
  }

  // Test de la page d'accueil des raretés
  public function testIndex()
  {
    $this->actingAs($this->adminUser);

    $result = $this->get('/admin/rarity');
    $result->assertOK();
    $result->assertSee('Liste des raretés');
    $result->assertSee('Créer une nouvelle rareté');
    $result->assertSeeElement('#rarityTable');
    $result->assertSee('Taux de drop');
  }

  // Test de création d'une rareté
  public function testInsert()
  {
    $this->actingAs($this->adminUser);

    $result = $this->post('/admin/rarity/insert', [
      'name'             => 'Test Rarity',
      'drop_rate'        => '0.05',
      'color_background' => '#FF00FF',
    ]);

    $result->assertRedirectTo(site_url('/admin/rarity'));
    $result->assertSessionHas('messages');
  }
}
