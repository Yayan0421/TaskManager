<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Requires "Authorization: Bearer <token>" on API routes.
 * On success, puts the user's id in the X-Auth-User-Id request header for the controller.
 */
class ApiAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $header = $request->getHeaderLine('Authorization');
        $token  = str_starts_with($header, 'Bearer ') ? trim(substr($header, 7)) : '';
        $user   = (new UserModel())->findByApiToken($token);

        if (! $user) {
            return service('response')
                ->setStatusCode(401)
                ->setJSON(['status' => 401, 'error' => 401, 'messages' => ['error' => 'Unauthorized. Login via POST /api/login and send the token as a Bearer token.']]);
        }

        // Always overwritten here, so a client-sent X-Auth-User-Id can't be used to impersonate.
        $request->setHeader('X-Auth-User-Id', (string) $user['id']);

        return $request;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
