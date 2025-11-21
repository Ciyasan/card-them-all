<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BattleType extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'auto_increment' => true
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            'id_booster' => [
                'type' => 'INT',
                'null' => true
            ],
            'quantity' => [
                'type' => 'INT',
                'default' => 1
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
        $this->forge->addForeignKey('id_booster', 'booster', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->createTable('battle_type');
    }

    public function down()
    {
        $this->forge->dropTable('battle_type');
    }
}
