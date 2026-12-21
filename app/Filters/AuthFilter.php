<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Requires a signed-in, active user.
 *
 * The user record is reloaded on every protected request so that
 * deactivation or role changes take effect immediately, even for
 * sessions that were created earlier.
 */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login')
                ->with('error', 'Please sign in to continue.');
        }

        $user = (new UserModel())->find((int) session()->get('user_id'));

        if ($user === null || ($user['status'] ?? '') !== 'active') {
            session()->destroy();

            return redirect()->to('/login')
                ->with('error', 'Please sign in to continue.');
        }

        // Keep the session copy in sync with the database.
        session()->set([
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
        ]);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
