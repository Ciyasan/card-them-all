<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TypeEffectiveness extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_attacking_type' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => false
            ],
            'id_defending_type' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => false
            ],
            'multiplier' => [
                'type' => 'DECIMAL',
                'constraint' => '3,2',
                'null' => false,
                'default' => 1.0
            ]
        ]);

        $this->forge->addKey(['id_attacking_type', 'id_defending_type'], true);

        // Utiliser CASCADE pour les deux actions
        $this->forge->addForeignKey('id_attacking_type', 'monster_type', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_defending_type', 'monster_type', 'id', 'CASCADE', 'CASCADE');

        $this->forge->createTable('type_effectiveness');
    }

    public function down()
    {
        $this->forge->dropTable('type_effectiveness');
    }
}
