<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DataMaster extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'         => 'INT',
                'constraint'   => 11,
                'unsigned'     => true,
                'auto_increment' => true,
            ],
            'kategori' => [
                'type'          => 'VARCHAR',
                'constraint'    => 50,
                'null'          => false,
            ],
            'parent_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true
            ],
            'label' => [
                'type'          => 'VARCHAR',
                'constraint'    => 120,
                'null'          => false,
            ],
            'urutan' => [
                'type'          => 'INT',
                'null'          => true,
            ],
            'is_aktif' => [
                'type'          => 'TINYINT',
                'constraint'    => 1,
                'null'          => false,
                'default'       => 1 ?? '1',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('parent_id');
        $this->forge->addKey('id', true);
        $this->forge->createTable('data_master');
    }

    public function down()
    {
        $this->forge->dropTable('data_master');
    }
}
