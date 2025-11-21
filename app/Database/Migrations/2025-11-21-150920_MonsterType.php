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
                'auto_increment' => true
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'unique' => true
            ],
            'color' => [
                'type' => 'VARCHAR',
                'constraint' => 7,
                'unique' => true
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('monster_type');
    }

    public function down()
    {
        $this->forge->dropTable('monster_type');
    }
}
