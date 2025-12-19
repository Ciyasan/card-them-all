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
      'password' => 'admin123',
    ]);
    $users->save($admin);
    $admin = $users->findById($users->getInsertID());
    $admin->createEmailIdentity([
      'email' => 'admin@cardthemall.local',
      'password' => 'admin123',
    ]);
    $admin->addGroup('admin');

    // ========== JOUEUR INTERMÉDIAIRE ==========
    $intermediate = new User([
      'username' => 'joueur_intermediaire',
      'password' => 'password123',
    ]);
    $users->save($intermediate);
    $intermediate = $users->findById($users->getInsertID());
    $intermediate->createEmailIdentity([
      'email' => 'intermediaire@cardthemall.local',
      'password' => 'password123',
    ]);

    // ========== JOUEUR DÉBUTANT ==========
    $beginner = new User([
      'username' => 'nouveau_joueur',
      'password' => 'password123',
    ]);
    $users->save($beginner);
    $beginner = $users->findById($users->getInsertID());
    $beginner->createEmailIdentity([
      'email' => 'debutant@cardthemall.local',
      'password' => 'password123',
    ]);
  }
}
