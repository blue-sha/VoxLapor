<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class TanggapanLaporan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'laporan_id' => ['type' => 'INT', 'unsigned' => true, 'null' => false],
            'petugas_id' => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'tanggal_pemeriksaan' => ['type' => 'DATE', 'null' => false],
            'hasil_pemeriksaan' => ['type' => 'TEXT', 'null' => false],
            'tindakan_dilakukan' => ['type' => 'TEXT', 'null' => false],
            'status_penanganan' => ['type' => 'ENUM', 'constraint' => ['selesai', 'dalam proses', 'menunggu pengadaan/penggantian', 'diteruskan ke unit terkait'], 'null' => false],
            'target_penyelesaian' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'catatan_revisi' => ['type' => 'TEXT', 'null' => true],
            'jawaban_revisi' => ['type' => 'TEXT', 'null' => true],
            'tanggal_jawaban_revisi' => ['type' => 'DATETIME', 'null' => true],
            'status_revisi' => ['type' => 'ENUM', 'constraint' => ['selesai', 'menunggu', 'diproses'], 'null' => true],
            'tanda_tangan' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('laporan_id');
        $this->forge->addForeignKey('laporan_id', 'laporan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addKey('petugas_id');
        $this->forge->addForeignKey('petugas_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('tanggapan_laporan');
    }

    public function down()
    {
        $this->forge->dropTable('tanggapan_laporan');
    }
}
