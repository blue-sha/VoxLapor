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


    public function generatePassword() {}

    public function trackUser(int $user_id)
    {
        if ($user_id <= 0) {
            throw new InvalidArgumentException("ID user harus berupa bilangan bulat positif.");
        }
    }
}
