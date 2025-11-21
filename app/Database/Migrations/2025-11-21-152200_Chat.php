<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Chat extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'auto_increment' => true
            ],
            'content' => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],
            'id_sender' => [
                'type' => 'INT',
                'null' => true
            ],
            'id_receiver' => [
                'type' => 'INT',
                'null' => true
            ],
            'created_at' => [
                'type' => 'DATETIME'
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('id_sender', 'user', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->addForeignKey('id_receiver', 'user', 'id', 'SET NULL', 'RESTRICT');
        $this->forge->createTable('chat');
    }

    public function down()
    {
        $this->forge->dropTable('chat');
    }
}
