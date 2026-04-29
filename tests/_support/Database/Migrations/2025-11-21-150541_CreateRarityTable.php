<?php

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRarityTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            'drop_rate' => [
                'type' => 'FLOAT',
                'null' => false,
            ],
            'color_background' => [
                'type'       => 'VARCHAR',
                'constraint' => 7,
                'null'       => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('rarity');
    }

    public function down(): void
    {
        $this->forge->dropTable('rarity');
    }
}
