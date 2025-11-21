<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BoosterCollection extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'auto_increment' => true
            ],
            'id_user' => [
                'type' => 'INT',
                'null' => true
            ],
            'id_booster' => [
                'type' => 'INT',
                'null' => true
            ],
            'quantity' => [
                'type' => 'INT'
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
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_user', 'user', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->addForeignKey('id_booster', 'booster', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->createTable('booster_collection');
    }

    public function down()
    {
        $this->forge->dropTable('booster_collection');
    }
}
