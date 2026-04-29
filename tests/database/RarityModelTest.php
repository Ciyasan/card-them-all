<?php

namespace Tests\Database;

use App\Models\RarityModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;


final class RarityModelTest extends CIUnitTestCase
{
  use DatabaseTestTrait;

  // Configuration des tests
  protected $migrate = true;
  protected $refresh = true;
  protected $DBGroup = 'tests';
  protected $namespace = 'Tests\Support';
  protected $seed = 'Tests\Support\Database\Seeds\RarityTestSeeder';

  private RarityModel $rarityModel;
  private int $commonId;
  private int $uncommonId;
  private int $rareId;
  private int $epicId;
  private int $legendaryId;
  private int $mythicId;
  private int $eventId;

  protected function setUp(): void
  {
    parent::setUp();
    $this->rarityModel = new RarityModel();
    $this->commonId = 1;
    $this->uncommonId = 2;
    $this->rareId = 3;
    $this->epicId = 4;
    $this->legendaryId = 5;
    $this->mythicId = 6;
    $this->eventId = 7;
  }

  //Test de création d'une rareté
  public function testCanCreateRarity()
  {
    $data = [
      'name'             => 'Test Rarity',
      'drop_rate'        => 0.02,
      'color_background' => '#ABCDEF',
    ];

    $rarityId = $this->rarityModel->insert($data);

    $this->assertIsInt($rarityId);
    $this->assertGreaterThan(0, $rarityId);
    $this->seeInDatabase('rarity', ['name' => 'Test Rarity', 'color_background' => '#ABCDEF']);
  }

  //Test de mise à jour d'une rareté
  public function testCanUpdateRarity()
  {
    //Créer une rareté à mettre à jour
    $rarityId = $this->rarityModel->insert([
      'name'             => 'Update Test',
      'drop_rate'        => 0.03,
      'color_background' => '#123456',
    ]);

    // Mettre à jour la rareté
    $this->rarityModel->update($rarityId, [
      'name'             => 'Updated Rarity',
      'drop_rate'        => 0.04,
      'color_background' => '#654321',
    ]);

    // Vérifier que les données ont été mises à jour
    $rarity = $this->rarityModel->find($rarityId);
    $this->assertEquals('Updated Rarity', $rarity['name']);
    $this->assertEquals(0.04, $rarity['drop_rate']);
    $this->assertEquals('#654321', $rarity['color_background']);
  }

  //Test de validation : nom requis
  public function testValidationRequiredName()
  {
    $data = [
      'drop_rate'        => 0.02,
      'color_background' => '#ABCDEF',
    ];

    $result = $this->rarityModel->insert($data);

    $this->assertFalse($result);
    $errors = $this->rarityModel->errors();
    $this->assertArrayHasKey('name', $errors);
  }

  //Test de validation : drop_rate doit être un décimal
  public function testValidationDropRateIsDecimal()
  {
    $data = [
      'name'             => 'Invalid Drop Rate',
      'drop_rate'        => 'not_a_decimal',
      'color_background' => '#ABCDEF',
    ];
    $result = $this->rarityModel->insert($data);
    $this->assertFalse($result);
    $errors = $this->rarityModel->errors();
    $this->assertArrayHasKey('drop_rate', $errors);
  }
}
