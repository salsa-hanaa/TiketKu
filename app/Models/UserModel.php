<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $allowedFields = ['role_id','name','email','password','phone','status','reset_token','reset_expires_at','last_login_at'];

    /** Ambil user beserta nama role. */
    public function withRole()
    {
        return $this->select('users.*, roles.role_name')->join('roles', 'roles.id = users.role_id');
    }

    public function findByEmail(string $email): ?array
    {
        return $this->withRole()->where('users.email', strtolower(trim($email)))->first();
    }

    public function findWithRole(int $id): ?array
    {
        return $this->withRole()->where('users.id', $id)->first();
    }

    /** Daftar user berdasarkan nama role. */
    public function byRole(string $role): array
    {
        return $this->withRole()->where('roles.role_name', $role)->where('users.status', 'active')->orderBy('users.name')->findAll();
    }
}
