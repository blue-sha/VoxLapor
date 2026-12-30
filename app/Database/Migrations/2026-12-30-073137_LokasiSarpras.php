<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class LokasiSarpras extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 10,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'tipe_lokasi' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'nama_lokasi' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'fungsi_lokasi' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'jumlah_lantai' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'ruangan_singkat' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'latitude' => [
                'type'       => 'DECIMAL',
                'constraint' => [10, 7],
                'null'       => true,
            ],
            'longitude' => [
                'type' => 'DECIMAL',
                'constraint' => [10, 7],
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('lokasi_sarpras');
    }

    public function down()
    {
        $this->forge->dropTable('lokasi_sarpras');
    }
}
