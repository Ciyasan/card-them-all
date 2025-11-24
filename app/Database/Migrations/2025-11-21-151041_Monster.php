<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Monster extends Migration
{

    public function up()
{
    $this->forge->addField([
        'id' => [
            'type' => 'INT',
            'auto_increment' => true,
            'unsigned' => true
        ],
        'name' => [
            'type' => 'VARCHAR',
            'constraint' => 255,
            'unique' => true,
            'null' => false
        ],
        'id_rarity' => [
            'type' => 'INT',
            'unsigned' => true,
            'null' => false
        ],
        'id_type' => [
            'type' => 'INT',
            'unsigned' => true,
            'null' => false
        ],
        'attack_power' => [
            'type' => 'INT',
            'null' => false
        ],
        'health_points' => [
            'type' => 'INT',
            'null' => false
        ],
        'evolution_stage' => [
            'type' => 'INT',
            'default' => 0
        ],
        'description' => [
            'type' => 'TEXT',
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
    $this->forge->addForeignKey('id_rarity', 'rarity', 'id', 'CASCADE', 'RESTRICT');
    $this->forge->addForeignKey('id_type', 'monster_type', 'id', 'CASCADE', 'RESTRICT');
    $this->forge->createTable('monster');
}

    public function down()
    {
        $this->forge->dropTable('monster');
    }
}
