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
                'auto_increment' => true,
                'unsigned' => true
            ],
            'content' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => false
            ],
            'id_sender' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => false
            ],
            'id_receiver' => [
                'type' => 'INT',
                'unsigned' => true,
                'null' => false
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
        $this->forge->addForeignKey('id_sender', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('id_receiver', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('chat');
    }

    public function down()
    {
        $this->forge->dropTable('chat');
    }
}
