<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'cms_users';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'email','username','display_name','password_hash','is_active','last_login_at'
    ];

    protected $validationRules = [
        'email' => 'required|valid_email|max_length[190]',
        'username' => 'required|max_length[50]',
        'display_name' => 'required|max_length[120]',
    ];

    public function setPassword(int $userId, string $password): bool
    {
        return (bool) $this->update($userId, [
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
        ]);
    }

    public function verifyLogin(string $identity, string $password): ?array
    {
        $user = $this->groupStart()
                        ->where('email', $identity)
                        ->orWhere('username', $identity)
                     ->groupEnd()
                     ->first();

        if (! $user) return null;
        if (empty($user['is_active'])) return null;
        if (empty($user['password_hash'])) return null;
        if (! password_verify($password, $user['password_hash'])) return null;

        return $user;
    }
}
