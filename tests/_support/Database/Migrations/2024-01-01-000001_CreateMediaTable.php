<?php

namespace Tests\Support\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMediaTable extends Migration
{
    public function up(): void
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'file_path'   => ['type' => 'TEXT', 'null' => false],
            'entity_id'   => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'entity_type' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => false],
            'title'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'alt'         => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('media', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('media', true);
    }
}
