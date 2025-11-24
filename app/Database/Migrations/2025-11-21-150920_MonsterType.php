<?php
namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\Forge;

class MonsterType extends Migration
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
            'color' => [
                'type' => 'VARCHAR',
                'constraint' => 7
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