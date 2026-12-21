<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Dashboard extends BaseController
{
    /**
     * Protected dashboard. The auth route filter requires an
     * active signed-in user before this runs.
     */
    public function index(): string|RedirectResponse
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // Load fresh user data so role/status changes take effect.
        $user = (new UserModel())->find((int) session()->get('user_id'));

        if ($user === null || ($user['status'] ?? '') !== 'active') {
            session()->destroy();

            return redirect()->to('/login');
        }

        return view('dashboard/index', [
            'title' => 'Dashboard',
            'user'  => $user,
        ]);
    }
}
