<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\Forge;

class Rarity extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false
            ],
            'drop_rate' => [
                'type' => 'FLOAT',
                'null' => false
            ],
            'color_background' => [
                'type' => 'VARCHAR',
                'constraint' => 7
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