<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BattlingMonster extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_monster' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => false,
            ],
            'id_battle_team' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => false,
            ]
        ]);
        $this->forge->addForeignKey('id_monster', 'monster', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('id_battle_team', 'battle_team', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('battling_monster');
    }

    public function down()
    {
        $this->forge->dropTable('battling_monster');
    }
}
