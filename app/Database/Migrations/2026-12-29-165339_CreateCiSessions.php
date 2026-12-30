<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateCiSessions extends Migration
{
    public function up(): void
    {
        // Jika tabel sudah ada (mis. hasil import/dump lama), perbaiki tipe timestamp & index saja
        if ($this->db->tableExists('ci_sessions')) {
            $this->forge->modifyColumn('ci_sessions', [
                'timestamp' => [
                    'name'       => 'timestamp',
                    'type'       => 'BIGINT',
                    'constraint' => 20,
                    'unsigned'   => true,
                    'null'       => false,
                    'default'    => 0,
                ],
            ]);

            $this->ensureTimestampIndex();
            return;
        }

        $fields = [
            'id' => [
                'type'       => 'VARCHAR',
                'constraint' => 128,
                'null'       => false,
            ],
            'ip_address' => [
                'type'       => 'VARCHAR',
                'constraint' => 45,
                'null'       => false,
            ],
            'timestamp' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'unsigned'   => true,
                'null'       => false,
                'default'    => 0,
            ],
            'data' => [
                'type' => 'BLOB',
                'null' => false,
            ],
        ];

        $this->forge->addField($fields);
        $this->forge->addKey('id', true); // PRIMARY KEY (id)
        $this->forge->addKey('timestamp', false, false, 'ci_sessions_timestamp');

        $attributes = [];
        if ($this->db->DBDriver === 'MySQLi') {
            $attributes = [
                'ENGINE'  => 'InnoDB',
                'COMMENT' => new RawSql("'CodeIgniter 4 Database Session Storage'"),
            ];
        }

        $this->forge->createTable('ci_sessions', true, $attributes);

        // Jika pakai MySQL/MariaDB dan matchIP aktif di Config\Session,
        // aktifkan composite key (id, ip_address) sesuai kebutuhan driver CI4.
    }

    public function down(): void
    {
        $this->forge->dropTable('ci_sessions', true);
    }

    private function ensureTimestampIndex(): void
    {
        $indexes = $this->db->getIndexData('ci_sessions');
        foreach ($indexes as $index) {
            $fields = $index->fields ?? [];
            if ($fields === ['timestamp']) {
                return;
            }
        }

        $this->forge->addKey('timestamp', false, false, 'ci_sessions_timestamp');
        $this->forge->processIndexes('ci_sessions');
    }
}
