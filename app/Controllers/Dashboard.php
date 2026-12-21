<?php

namespace App\Controllers;

use App\Models\LeadModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Dashboard extends BaseController
{
    /**
     * Protected dashboard. The auth route filter requires an
     * active signed-in user before this runs.
     *
     * Admins and staff see real user and lead stats and the
     * latest users. Customers see only their own welcome card —
     * never other users' data or internal leads.
     */
    public function index(): string|RedirectResponse
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $users = new UserModel();

        // Load fresh user data so role/status changes take effect.
        $user = $users->find((int) session()->get('user_id'));

        if ($user === null || ($user['status'] ?? '') !== 'active') {
            session()->destroy();

            return redirect()->to('/login');
        }

        $canSeeStats = in_array($user['role'], ['admin', 'staff'], true);

        return view('dashboard/index', [
            'title'       => 'Dashboard',
            'user'        => $user,
            'stats'       => $canSeeStats ? $users->dashboardStats() : null,
            'leadStats'   => $canSeeStats ? (new LeadModel())->dashboardStats() : null,
            'recentUsers' => $canSeeStats ? $users->recentUsers(5) : [],
        ]);
    }
}
