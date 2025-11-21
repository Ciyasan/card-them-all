<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Rarity extends Migration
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
            'drop_rate' => [
                'type' => 'FLOAT'
            ],
            'color_background' => [
                'type' => 'VARCHAR',
                'constraint' => 7,
                'unique' => true
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('rarity');
    }

    public function down()
    {
        $this->forge->dropTable('rarity');
    }
}
