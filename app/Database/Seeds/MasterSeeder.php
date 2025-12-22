<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class MasterSeeder extends Seeder
{
  public function run(): void
  {
    // ========== 1. TABLES DE RÉFÉRENCE ==========
    echo "→ Création des raretés...\n";
    $this->call('RaritySeeder');

    echo "→ Création des types de monstres...\n";
    $this->call('MonsterTypeSeeder');

    echo "→ Création de la génération Alpha...\n";
    $this->call('GenerationSeeder');

    // ========== 2. LOGOS DES TYPES ==========
    echo "→ Ajout des logos des types de monstres...\n";
    $this->call('MonsterTypeLogoSeeder');

    // ========== 2.5. EFFICACITÉS DES TYPES ==========
    echo "→ Configuration des forces et faiblesses des types...\n";
    $this->call('TypeEffectivenessSeeder');

    // ========== 3. MONSTRES PAR TYPE ==========
    echo "→ Peuplement des monstres de type Feu...\n";
    $this->call('FireMonsterSeeder');

    echo "→ Peuplement des monstres de type Eau...\n";
    $this->call('WaterMonsterSeeder');

    echo "→ Peuplement des monstres de type Plante...\n";
    $this->call('PlantMonsterSeeder');

    echo "→ Peuplement des monstres de type Normal...\n";
    $this->call('NormalMonsterSeeder');

    echo "→ Peuplement des monstres de type Électrique...\n";
    $this->call('ElectricMonsterSeeder');

    echo "→ Peuplement des monstres de type Air...\n";
    $this->call('AirMonsterSeeder');

    echo "→ Peuplement des monstres de type Terre...\n";
    $this->call('EarthMonsterSeeder');

    echo "→ Peuplement des monstres de type Lumière...\n";
    $this->call('LightMonsterSeeder');

    echo "→ Peuplement des monstres de type Ténèbres...\n";
    $this->call('DarkMonsterSeeder');

    // ========== 4. IMAGES DES MONSTRES ==========
    echo "→ Ajout des images des monstres...\n";
    $this->call('MonsterMediaSeeder');

    // ========== 5. BOOSTERS ==========
    echo "→ Création des boosters et leur contenu...\n";
    $this->call('BoosterSeeder');

    // ========== 6. TYPES DE BATAILLES ==========
    echo "→ Création des types de batailles (PvE, PvP)...\n";
    $this->call('BattleTypeSeeder');

    // ========== 7. UTILISATEURS ==========
    echo "→ Création des utilisateurs...\n";
    $this->call('UserSeeder');

    // ========== 8. COLLECTIONS DES UTILISATEURS ==========
    echo "→ Attribution des collections aux utilisateurs...\n";
    $this->call('UserCollectionSeeder');

    echo "\n✓ Tous les seeders ont été exécutés avec succès !\n";
  }
}
