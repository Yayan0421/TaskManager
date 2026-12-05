<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['name', 'email', 'password', 'api_token', 'avatar'];

    public const AVATAR_DIR = FCPATH . 'uploads/avatars/';

    /** Public URL of a user's avatar, or null when they have none. */
    public static function avatarUrl(?string $file): ?string
    {
        return $file ? '/uploads/avatars/' . rawurlencode($file) : null;
    }
    protected $useTimestamps = true;

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data): array
    {
        if (isset($data['data']['password'])) {
            $data['data']['password'] = password_hash(
                $data['data']['password'],
                PASSWORD_DEFAULT
            );
        }
        return $data;
    }

    /** Find the user that owns a plain API token (only its hash is stored). */
    public function findByApiToken(string $token): ?array
    {
        return $token === '' ? null : $this->where('api_token', hash('sha256', $token))->first();
    }
}

