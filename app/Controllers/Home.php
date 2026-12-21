<?php

namespace App\Controllers;

use CodeIgniter\HTTP\RedirectResponse;

class Home extends BaseController
{
    /**
     * Send visitors to the dashboard when signed in, otherwise to login.
     */
    public function index(): RedirectResponse
    {
        return session()->get('isLoggedIn')
            ? redirect()->to('/dashboard')
            : redirect()->to('/login');
    }
}
