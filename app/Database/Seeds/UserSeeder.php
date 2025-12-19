<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\Shield\Entities\User;

class UserSeeder extends Seeder
{
  public function run(): void
  {
    $users = auth()->getProvider();

    // ========== ADMIN ==========
    $admin = new User([
      'username' => 'admin',
      'email'    => 'admin@cardthemall.local',
      'password' => 'admin123',
    ]);
    $users->save($admin);
    $admin = $users->findById($users->getInsertID());
    $admin->addGroup('superadmin');

    // ========== JOUEUR INTERMÉDIAIRE ==========
    $intermediate = new User([
      'username' => 'joueur_intermediaire',
      'email'    => 'intermediaire@cardthemall.local',
      'password' => 'password123',
    ]);
    $users->save($intermediate);

    // ========== JOUEUR DÉBUTANT ==========
    $beginner = new User([
      'username' => 'nouveau_joueur',
      'email'    => 'debutant@cardthemall.local',
      'password' => 'password123',
    ]);
    $users->save($beginner);
  }
}
