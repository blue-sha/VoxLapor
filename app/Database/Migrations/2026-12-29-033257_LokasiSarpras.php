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
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'latitude' => [
                'type'       => 'DECIMAL',
                'constraint' => [10, 7],
                'null'       => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('lokasi_sarpras');
    }

    public function down()
    {
        $this->forge->dropTable('lokasi_sarpras');
    }
}
