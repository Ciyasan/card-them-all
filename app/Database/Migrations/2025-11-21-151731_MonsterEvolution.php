<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class MonsterEvolution extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_unevolved_monster' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => false
            ],
            'id_evolved_monster' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => false
            ],
            'required_quantity' => [
                'type' => 'INT',
                'null' => false
            ]
        ]);
        $this->forge->addKey(['id_unevolved_monster', 'id_evolved_monster'], true);
        $this->forge->addForeignKey('id_unevolved_monster', 'monster', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('id_evolved_monster', 'monster', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('monster_evolution');
    }

    public function down()
    {
        $this->forge->dropTable('monster_evolution');
    }
}
