<?php

namespace Tests\Database;

use App\Models\MonsterTypeModel;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;

final class MonsterTypeModelTest extends CIUnitTestCase
{
    use DatabaseTestTrait;

    // Configuration des tests
    protected $migrate   = true;
    protected $refresh   = true;
    protected $DBGroup   = 'tests';
    protected $namespace = 'Tests\Support';
    protected $seed      = 'Tests\Support\Database\Seeds\MonsterTypeTestSeeder';

    private MonsterTypeModel $typeModel;
    private int $fireId;
    private int $plantId;
    private int $waterId;
    private int $normalId;
    private int $lightId;
    private int $darkId;
    private int $electricId;
    private int $airId;
    private int $earthId;

    protected function setUp(): void
    {
        parent::setUp();
        $this->typeModel = new MonsterTypeModel();
        $this->fireId = 1;
        $this->plantId = 2;
        $this->waterId = 3;
        $this->normalId = 4;
        $this->lightId = 5;
        $this->darkId = 6;
        $this->electricId = 7;
        $this->airId = 8;
        $this->earthId = 9;
    }

    //Test de suppression d'un type de monstre
    public function testCanDeleteMonsterType()
    {
        $typeId = $this->typeModel->insert([
            'name'  => 'Test Type',
            'color' => '#123456',
        ]);
        $this->typeModel->delete($typeId);
        $type = $this->typeModel->find($typeId);
        $this->assertNull($type);
    }

    //Test du nombre de types de monstres
    public function testNumberOfTypes()
    {
        $types = $this->typeModel->findAll();
        $this->assertCount(9, $types);
    }
}
