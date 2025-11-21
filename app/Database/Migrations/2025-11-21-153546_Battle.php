<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Battle extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'auto_increment' => true
            ],
            'id_team1' => [
                'type' => 'INT',
                'null' => true
            ],
            'id_team2' => [
                'type' => 'INT',
                'null' => true
            ],
            'id_winner' => [
                'type' => 'INT',
                'null' => true
            ],
            'id_battle_type' => [
                'type' => 'INT',
                'null' => true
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
        $this->forge->addForeignKey('id_team1', 'battle_team', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->addForeignKey('id_team2', 'battle_team', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->addForeignKey('id_winner', 'user', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->addForeignKey('id_battle_type', 'battle_type', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->createTable('battle');
    }

    public function down()
    {
        $this->forge->dropTable('battle');
    }
}
