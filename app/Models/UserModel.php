<?php

namespace App\Models;

use CodeIgniter\Model;
use InvalidArgumentException;

class UserModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'email',
        'username',
        'password_hash',
        'reset_hash',
        'reset_at',
        'reset_expires',
        'activate_hash',
        'status',
        'status_message',
        'active',
        'force_pass_reset',
        'permissions',
        'deleted_at',
        'full_name',
        'foto_profil',
        'tanda_tangan',
        'jabatan'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    public function getUsersWithRole(?array $filters = []): array
    {
        $filters = $filters ?? [];

        if (! empty($filters['user_id'])) {
            if ($filters['user_id'] <= 0) {
                throw new InvalidArgumentException('ID user harus berupa bilangan bulat positif.');
            }
        }

        if (! empty($filters['only_deleted'])) {
            $this->onlyDeleted();
        }

        $this->select([
            'users.id',
            'users.email',
            'users.username',
            'users.full_name',
            'users.foto_profil',
            'users.jabatan',
            'users.active',
            'users.created_at',
            'users.updated_at',
            'users.deleted_at',
            'role.name AS role',
        ])
            ->join('auth_groups_users', 'auth_groups_users.user_id = users.id', 'left')
            ->join('auth_groups AS role', 'role.id = auth_groups_users.group_id', 'left');

        if (! empty($filters['user_id'])) {
            $single = $this->where('users.id', (int) $filters['user_id'])->first();
            return is_array($single) ? $single : [];
        }

        if (! empty($filters['role'])) {
            $this->where('role.name', (string) $filters['role']);
        }

        return $this->orderBy('users.id', 'ASC')->findAll();
    }


    public function generatePassword(int $randomLength = 8): string
    {
        if ($randomLength < 4 || $randomLength > 32) {
            throw new InvalidArgumentException('Panjang kode acak harus antara 4 sampai 32 karakter.');
        }

        // Karakter mudah dibaca (menghindari karakter ambigu seperti 0/O, 1/l/I)
        $alphabet = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $maxIndex = strlen($alphabet) - 1;
        $suffix   = '';

        for ($i = 0; $i < $randomLength; $i++) {
            $suffix .= $alphabet[random_int(0, $maxIndex)];
        }

        return 'vox' . $suffix;
    }

    public function trackUser(int $user_id, int $activeWindowMinutes = 30): string
    {
        if ($user_id <= 0) {
            throw new InvalidArgumentException('ID user harus berupa bilangan bulat positif.');
        }

        $user = $this->withDeleted()
            ->select(['id', 'username', 'email', 'active', 'deleted_at'])
            ->find($user_id);

        if (! is_array($user)) {
            throw new InvalidArgumentException("User dengan ID {$user_id} tidak ditemukan.");
        }

        $db    = $this->db;
        $email = (string) ($user['email'] ?? '');

        // 1. Rekap login dari tabel MythAuth auth_logins
        $statsBuilder = $db->table('auth_logins')
            ->select([
                'COUNT(*) AS jumlah_login',
                'SUM(CASE WHEN success = 1 THEN 1 ELSE 0 END) AS jumlah_berhasil',
                'SUM(CASE WHEN success = 0 THEN 1 ELSE 0 END) AS jumlah_gagal',
                'MAX(CASE WHEN success = 1 THEN date ELSE NULL END) AS terakhir_login_berhasil',
                'MAX(date) AS terakhir_aktivitas_login',
            ])
            ->groupStart()
            ->where('user_id', $user_id);

        if ($email !== '') {
            $statsBuilder->orGroupStart()
                ->where('user_id IS NULL', null, false)
                ->where('email', $email)
                ->groupEnd();
        }

        $stats = $statsBuilder->groupEnd()->get()->getRowArray() ?? [];

        // 2. IP address terakhir dari auth_logins
        $lastLogBuilder = $db->table('auth_logins')
            ->select(['ip_address'])
            ->groupStart()
            ->where('user_id', $user_id);

        if ($email !== '') {
            $lastLogBuilder->orGroupStart()
                ->where('user_id IS NULL', null, false)
                ->where('email', $email)
                ->groupEnd();
        }

        $lastLog = $lastLogBuilder->groupEnd()
            ->orderBy('date', 'DESC')
            ->orderBy('id', 'DESC')
            ->get()
            ->getRowArray();

        $ipAddress      = (string) ($lastLog['ip_address'] ?? '-');
        $jumlahLogin    = (int) ($stats['jumlah_login'] ?? 0);
        $jumlahBerhasil = (int) ($stats['jumlah_berhasil'] ?? 0);
        $jumlahGagal    = (int) ($stats['jumlah_gagal'] ?? 0);
        $terakhirRaw    = $stats['terakhir_login_berhasil'] ?? $stats['terakhir_aktivitas_login'] ?? null;
        $terakhirLogin  = $terakhirRaw ? substr((string) $terakhirRaw, 0, 10) : '-';

        // 3. Cek status aktif via ci_sessions
        $status = 'Tidak Aktif';
        if ((int) ($user['active'] ?? 0) === 1 && empty($user['deleted_at']) && $db->tableExists('ci_sessions')) {
            $cutoff = time() - ($activeWindowMinutes * 60);
            $idStr  = (string) $user_id;
            $idLen  = strlen($idStr);

            $sessions = $db->table('ci_sessions')
                ->select(['data', 'timestamp'])
                ->groupStart()
                ->where('timestamp >=', $cutoff)
                ->orWhere('timestamp', 4294967295)
                ->groupEnd()
                ->get()
                ->getResultArray();

            $loggedInPatterns = [
                '/logged_in\|s:' . $idLen . ':"' . preg_quote($idStr, '/') . '";/',
                '/logged_in";s:' . $idLen . ':"' . preg_quote($idStr, '/') . '";/',
                '/logged_in\|i:' . preg_quote($idStr, '/') . ';/',
                '/logged_in";i:' . preg_quote($idStr, '/') . ';/',
            ];

            foreach ($sessions as $session) {
                $payload = (string) ($session['data'] ?? '');
                if ($payload === '') {
                    continue;
                }

                $matchesUser = false;
                foreach ($loggedInPatterns as $pattern) {
                    if (preg_match($pattern, $payload) === 1) {
                        $matchesUser = true;
                        break;
                    }
                }

                if (! $matchesUser) {
                    continue;
                }

                // Jika timestamp DB adalah sentinel 4294967295, cek __ci_last_regenerate di payload
                $ts = (int) ($session['timestamp'] ?? 0);
                if ($ts === 4294967295 && preg_match('/__ci_last_regenerate\|i:(\d+);/', $payload, $m) === 1) {
                    if ((int) $m[1] < $cutoff) {
                        continue;
                    }
                }

                $status = 'Sedang Beroperasi';
                break;
            }
        }

        $username = (string) ($user['username'] ?? '-');

        return implode("\n", [
            $username,
            "{$jumlahLogin} Login",
            "{$jumlahBerhasil} Berhasil",
            "{$jumlahGagal} Gagal",
            "Terakhir Login: {$terakhirLogin}",
            "IP Address: {$ipAddress}",
            "Status: {$status}",
        ]);
    }
}
