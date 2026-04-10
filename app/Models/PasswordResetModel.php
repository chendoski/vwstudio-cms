<?php

namespace App\Models;

use CodeIgniter\Model;

class PasswordResetModel extends Model
{
    protected $table         = 'cms_password_resets';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    protected $allowedFields = [
        'user_id', 'email', 'token_hash', 'expires_at', 'used_at',
        'ip_address', 'user_agent', 'created_at',
    ];

    public function createToken(?int $userId, string $email, string $plainToken, \DateTimeInterface $expiresAt, array $meta = []): bool
    {
        $hash = hash('sha256', $plainToken);

        return (bool) $this->insert([
            'user_id'    => $userId,
            'email'      => $email,
            'token_hash' => $hash,
            'expires_at' => $expiresAt->format('Y-m-d H:i:s'),
            'used_at'    => null,
            'ip_address' => $meta['ip_address'] ?? null,
            'user_agent' => $meta['user_agent'] ?? null,
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function findValidByToken(string $plainToken): ?array
    {
        $hash = hash('sha256', $plainToken);

        $row = $this->where('token_hash', $hash)->first();
        if (! $row) return null;
        if (! empty($row['used_at'])) return null;

        $now = new \DateTimeImmutable('now');
        $exp = new \DateTimeImmutable($row['expires_at']);
        if ($exp < $now) return null;

        return $row;
    }

    public function markUsed(int $id): bool
    {
        return (bool) $this->update($id, [
            'used_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
