<?php

namespace App\Models;

use CodeIgniter\Model;
use Config\Services;

class AuditLogModel extends Model
{
    protected $table            = 'audit_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;

    protected $allowedFields = [
        'actor_user_id',
        'actor_role',
        'action',
        'target_table',
        'target_id',
        'target_kode',
        'before_json',
        'after_json',
        'keterangan',
        'ip_address',
        'user_agent',
        'created_at',
    ];

    protected $useTimestamps = false;

    /**
     * Method utama untuk mencatat aktivitas (cukup 1 baris di controller).
     * Contoh:
     * $audit->catat('status_changed', 'laporan', $id, $nomor, ['status' => 'tindak_lanjut'], ['status' => 'selesai'], 'Disahkan kepala unit');
     */
    public function catat(
        string $action,
        string $targetTable,
        ?int $targetId = null,
        ?string $targetKode = null,
        ?array $before = null,
        ?array $after = null,
        ?string $keterangan = null,
        ?int $actorUserId = null,
        ?string $actorRole = null
    ): bool {
        $request = Services::request();
        $session = session();

        // Sesuaikan key session atau helper Myth/Auth di project kamu
        $userId = $actorUserId ?? (function_exists('user_id') ? user_id() : ($session->get('user_id') ?? null));
        $role   = $actorRole   ?? ($session->get('role') ?? null);

        $data = [
            'actor_user_id' => $userId,
            'actor_role'    => $role,
            'action'        => $action,
            'target_table'  => $targetTable,
            'target_id'     => $targetId,
            'target_kode'   => $targetKode,
            'before_json'   => $before !== null ? json_encode($before, JSON_UNESCAPED_UNICODE) : null,
            'after_json'    => $after  !== null ? json_encode($after, JSON_UNESCAPED_UNICODE) : null,
            'keterangan'    => $keterangan,
            'ip_address'    => $request ? $request->getIPAddress() : null,
            'user_agent'    => $request ? mb_substr((string) $request->getUserAgent()->getAgentString(), 0, 255) : null,
            'created_at'    => date('Y-m-d H:i:s'),
        ];

        return (bool) $this->insert($data, false);
    }

    /**
     * Ambil daftar log terfilter untuk halaman Audit Log Admin.
     */
    public function getFilteredLogs(array $filters = [], int $perPage = 25)
    {
        $builder = $this->orderBy('created_at', 'DESC');

        if (!empty($filters['action'])) {
            $builder->where('action', $filters['action']);
        }
        if (!empty($filters['actor_role'])) {
            $builder->where('actor_role', $filters['actor_role']);
        }
        if (!empty($filters['target_table'])) {
            $builder->where('target_table', $filters['target_table']);
        }
        if (!empty($filters['search'])) {
            $q = trim($filters['search']);
            $builder->groupStart()
                ->like('target_kode', $q)
                ->orLike('keterangan', $q)
                ->orLike('action', $q)
                ->groupEnd();
        }
        if (!empty($filters['start_date'])) {
            $builder->where('created_at >=', $filters['start_date'] . ' 00:00:00');
        }
        if (!empty($filters['end_date'])) {
            $builder->where('created_at <=', $filters['end_date'] . ' 23:59:59');
        }

        return $builder->paginate($perPage);
    }

    /**
     * Ambil riwayat log untuk 1 laporan tertentu (misalnya di modal detail Admin).
     */
    public function getByTarget(string $targetTable, int $targetId): array
    {
        return $this->where('target_table', $targetTable)
            ->where('target_id', $targetId)
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }
}