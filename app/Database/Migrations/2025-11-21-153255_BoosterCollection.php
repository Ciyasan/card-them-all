<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BoosterCollection extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_user' => [
                'type' => 'INT',
                'null' => false,
                'unsigned' => true,
            ],
            'id_booster' => [
                'type' => 'INT',
                'null' => false,
                'unsigned' => true,
            ],
            'quantity' => [
                'type' => 'INT',
                'null' => false,
            ],
            'created_at' => [
                'type' => 'DATETIME'
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true
            ]
        ]);
        $this->forge->addForeignKey('id_user', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('id_booster', 'booster', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('booster_collection');
    }

    public function down()
    {
        $this->forge->dropTable('booster_collection');
    }
}
