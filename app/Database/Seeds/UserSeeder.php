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
    // Vérifier si l'utilisateur adminfullcard existe déjà
    $existingAdmin = $this->db->table('users')->where('username', 'adminfullcard')->get()->getRow();

    if (!$existingAdmin) {
      $admin = new User([
        'username' => 'adminfullcard',
      ]);
      $users->save($admin);
      $admin = $users->findById($users->getInsertID());

      // Insérer directement l'identité email dans la table
      $this->db->table('auth_identities')->insert([
        'user_id' => $admin->id,
        'type' => 'email_password',
        'secret' => 'adminfullcard@cardthemall.local',
        'secret2' => password_hash('admin123', PASSWORD_DEFAULT),
        'force_reset' => 0,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ]);

      $admin->addGroup('admin');
    }

    // ========== ADMIN (admin) ==========
    $existingSimpleAdmin = $this->db->table('users')->where('username', 'admin')->get()->getRow();

    if (!$existingSimpleAdmin) {
      $simpleAdmin = new User([
        'username' => 'admin',
      ]);
      $users->save($simpleAdmin);
      $simpleAdmin = $users->findById($users->getInsertID());

      // Insérer directement l'identité email dans la table
      $this->db->table('auth_identities')->insert([
        'user_id' => $simpleAdmin->id,
        'type' => 'email_password',
        'secret' => 'admin@admin.fr',
        'secret2' => password_hash('adminadmin', PASSWORD_DEFAULT),
        'force_reset' => 0,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ]);

      $simpleAdmin->addGroup('admin');
    }

    // ========== JOUEUR INTERMÉDIAIRE ==========
    $existingIntermediate = $this->db->table('users')->where('username', 'joueur_intermediaire')->get()->getRow();

    if (!$existingIntermediate) {
      $intermediate = new User([
        'username' => 'joueur_intermediaire',
      ]);
      $users->save($intermediate);
      $intermediate = $users->findById($users->getInsertID());

      $this->db->table('auth_identities')->insert([
        'user_id' => $intermediate->id,
        'type' => 'email_password',
        'secret' => 'intermediaire@cardthemall.local',
        'secret2' => password_hash('password123', PASSWORD_DEFAULT),
        'force_reset' => 0,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ]);
    }

    // ========== JOUEUR DÉBUTANT ==========
    $existingBeginner = $this->db->table('users')->where('username', 'nouveau_joueur')->get()->getRow();

    if (!$existingBeginner) {
      $beginner = new User([
        'username' => 'nouveau_joueur',
      ]);
      $users->save($beginner);
      $beginner = $users->findById($users->getInsertID());

      $this->db->table('auth_identities')->insert([
        'user_id' => $beginner->id,
        'type' => 'email_password',
        'secret' => 'debutant@cardthemall.local',
        'secret2' => password_hash('password123', PASSWORD_DEFAULT),
        'force_reset' => 0,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
      ]);
    }
  }
}
