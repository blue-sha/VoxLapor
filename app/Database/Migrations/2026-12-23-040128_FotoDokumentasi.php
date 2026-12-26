<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FotoDokumentasi extends Migration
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
            'laporan_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'tanggapan_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
            ],
            'kategori' => [
                'type'       => 'ENUM',
                'constraint' => ['keluhan', 'perbaikan'],
                'default'    => 'keluhan',
            ],
            'file_path' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'keterangan' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'uploaded_by' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'null'       => true,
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

        $this->forge->addKey('id', true);
        $this->forge->addKey(['laporan_id', 'kategori'], false, false, 'idx_laporan_kategori');
        $this->forge->addKey('tanggapan_id', false, false, 'idx_tanggapan');

        $this->forge->addForeignKey('laporan_id', 'laporan', 'id', 'CASCADE', 'CASCADE', 'fk_lampiran_laporan');
        $this->forge->addForeignKey('tanggapan_id', 'tanggapan_laporan', 'id', 'CASCADE', 'SET NULL', 'fk_lampiran_tanggapan');
        $this->forge->addForeignKey('uploaded_by', 'users', 'id', 'CASCADE', 'SET NULL', 'fk_lampiran_user');

        $this->forge->createTable('foto_dokumentasi');
    }

    public function down()
    {
        $this->forge->dropTable('foto_dokumentasi', true);
    }
}