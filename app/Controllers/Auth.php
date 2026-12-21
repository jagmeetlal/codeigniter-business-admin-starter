<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;

class Auth extends BaseController
{
    /**
     * Show the login form.
     */
    public function login(): string|RedirectResponse
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/login', [
            'title' => 'Sign in',
            'error' => session()->getFlashdata('error'),
            'email' => session()->getFlashdata('email') ?? '',
        ]);
    }

    /**
     * Handle the login form submission.
     */
    public function attempt(): RedirectResponse
    {
        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        if ($email === '' || $password === '') {
            return redirect()->back()
                ->with('error', 'Please enter your email and password.')
                ->with('email', $email);
        }

        $user = (new UserModel())->findByEmail($email);

        $valid = $user !== null
            && ($user['status'] ?? '') === 'active'
            && password_verify($password, $user['password_hash']);

        if (! $valid) {
            // Generic message on purpose: do not reveal whether the
            // email exists or the account is inactive.
            return redirect()->back()
                ->with('error', 'Invalid email or password.')
                ->with('email', $email);
        }

        // New session id after login to prevent session fixation.
        session()->regenerate(true);
        session()->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $user['id'],
            'user_name'  => $user['name'],
            'user_email' => $user['email'],
            'user_role'  => $user['role'],
        ]);

        return redirect()->to('/dashboard');
    }

    /**
     * Log the user out and return to the login page.
     */
    public function logout(): RedirectResponse
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
