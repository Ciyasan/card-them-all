<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class BoosterContent extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_booster' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => false,
            ],
            'id_monster' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => false,
            ]
        ]);
        $this->forge->addKey(['id_booster', 'id_monster'], true);
        $this->forge->addForeignKey('id_booster', 'booster', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('id_monster', 'monster', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('booster_content');
    }

    public function down()
    {
        $this->forge->dropTable('booster_content');
    }
}
