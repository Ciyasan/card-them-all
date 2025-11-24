<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Booster extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'auto_increment' => true,
                'unsigned' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'unique' => true,
                'null' => false
            ],
            'monster_quantity' => [
                'type' => 'INT',
                'default' => 5
            ],
            'base_booster_cost' => [
                'type' => 'INT',
                'null' => false
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true
            ],
            'id_generation' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => false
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
        $this->forge->addForeignKey('id_generation', 'generation', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('booster');
    }

    public function down()
    {
        $this->forge->dropTable('booster');
    }
}
