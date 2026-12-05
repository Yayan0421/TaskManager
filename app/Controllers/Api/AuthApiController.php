<?php

namespace App\Controllers\Api;

use App\Models\UserModel;
use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Controller;

class AuthApiController extends Controller
{
    use ResponseTrait;

    protected $format = 'json';

    /** POST /api/login  Body: {"email": "...", "password": "..."} */
    public function login()
    {
        $data = $this->request->getJSON(true) ?? [];
        $user = (new UserModel())->where('email', $data['email'] ?? '')->first();

        if (! $user || ! password_verify((string) ($data['password'] ?? ''), $user['password'])) {
            return $this->failUnauthorized('Invalid email or password.');
        }

        // New token on every login; replaces (and so revokes) the previous one.
        $token = bin2hex(random_bytes(32));
        (new UserModel())->update($user['id'], ['api_token' => hash('sha256', $token)]);

        return $this->respond(['token' => $token, 'user' => ['id' => $user['id'], 'name' => $user['name']]]);
    }

    /** POST /api/logout  (requires Bearer token) */
    public function logout()
    {
        (new UserModel())->update((int) $this->request->getHeaderLine('X-Auth-User-Id'), ['api_token' => null]);

        return $this->respond(['message' => 'Logged out.']);
    }
}
