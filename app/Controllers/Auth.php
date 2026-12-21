<?php

namespace App\Controllers;

use App\Models\PasswordResetModel;
use App\Models\UserModel;
use CodeIgniter\HTTP\RedirectResponse;
use Config\Services;
use Throwable;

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
            'title'   => 'Sign in',
            'error'   => session()->getFlashdata('error'),
            'success' => session()->getFlashdata('success'),
            'email'   => session()->getFlashdata('email') ?? '',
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

        // Inactive users cannot sign in.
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

    /**
     * Show the registration form.
     */
    public function register(): string|RedirectResponse
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/register', [
            'title'  => 'Create account',
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    /**
     * Create a new customer account.
     */
    public function storeRegister(): RedirectResponse
    {
        $rules = [
            'name'             => 'required|max_length[100]',
            'email'            => 'required|max_length[191]|valid_email|is_unique[users.email]',
            'password'         => 'required|min_length[8]|max_length[255]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $users = new UserModel();
        $saved = $users->insert([
            'name'          => trim((string) $this->request->getPost('name')),
            'email'         => strtolower(trim((string) $this->request->getPost('email'))),
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            // Self-registered accounts are always customers.
            'role'          => 'customer',
            'status'        => 'active',
        ]);

        if ($saved === false) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $users->errors());
        }

        return redirect()->to('/login')
            ->with('success', 'Account created. Please sign in.');
    }

    /**
     * Show the forgot-password form.
     */
    public function forgotPassword(): string|RedirectResponse
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        return view('auth/forgot_password', [
            'title'         => 'Forgot password',
            'message'       => session()->getFlashdata('message'),
            'devResetLink'  => session()->getFlashdata('devResetLink'),
            'email'         => session()->getFlashdata('email') ?? '',
        ]);
    }

    /**
     * Create a password-reset token and try to email the reset link.
     *
     * The response message is always the same, whether or not the
     * email belongs to an account, so this form cannot be used to
     * discover registered emails.
     */
    public function sendResetLink(): RedirectResponse
    {
        $email   = strtolower(trim((string) $this->request->getPost('email')));
        $message = 'If an account exists for that email, a password reset link has been sent.';

        $user      = $email !== '' ? (new UserModel())->findByEmail($email) : null;
        $resetLink = null;

        if ($user !== null && ($user['status'] ?? '') === 'active') {
            $resets = new PasswordResetModel();

            // Invalidate any earlier unused tokens for this user.
            $resets->where('user_id', (int) $user['id'])
                ->where('used_at', null)
                ->set('used_at', date('Y-m-d H:i:s'))
                ->update();

            $plainToken = bin2hex(random_bytes(32));

            $resets->insert([
                'user_id'    => (int) $user['id'],
                'token_hash' => hash('sha256', $plainToken),
                'expires_at' => date('Y-m-d H:i:s', time() + 3600), // 1 hour
                'used_at'    => null,
            ]);

            $resetLink = site_url('reset-password/' . $plainToken);

            $this->sendResetEmail($user['email'], $resetLink);
        }

        $redirect = redirect()->back()
            ->with('message', $message)
            ->with('email', $email);

        // Development only: show the link on screen so the flow can be
        // tested without a mail server. Never shown in production.
        if ($resetLink !== null && ENVIRONMENT === 'development') {
            $redirect->with('devResetLink', $resetLink);
        }

        return $redirect;
    }

    /**
     * Show the reset-password form for a valid token.
     */
    public function resetPassword(string $token): string
    {
        $record = (new PasswordResetModel())->findByToken($token);
        $valid  = (new PasswordResetModel())->isUsable($record);

        return view('auth/reset_password', [
            'title'  => 'Reset password',
            'token'  => $token,
            'valid'  => $valid,
            'errors' => session()->getFlashdata('errors') ?? [],
        ]);
    }

    /**
     * Set a new password using a valid, unused, unexpired token.
     */
    public function updatePassword(string $token): RedirectResponse
    {
        $resets = new PasswordResetModel();
        $record = $resets->findByToken($token);

        if (! $resets->isUsable($record)) {
            return redirect()->to('/forgot-password')
                ->with('message', 'That password reset link is invalid, expired, or already used. Please request a new one.');
        }

        $rules = [
            'password'         => 'required|min_length[8]|max_length[255]',
            'password_confirm' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()
                ->with('errors', $this->validator->getErrors());
        }

        $users = new UserModel();
        $users->update((int) $record['user_id'], [
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
        ]);

        // Mark this token used and invalidate any other open tokens.
        $now = date('Y-m-d H:i:s');
        $resets->where('user_id', (int) $record['user_id'])
            ->where('used_at', null)
            ->set('used_at', $now)
            ->update();

        return redirect()->to('/login')
            ->with('success', 'Password updated. Please sign in with your new password.');
    }

    /**
     * Try to email the reset link. Sending needs email configuration
     * (see .env.example); failures are logged, never shown to the user,
     * so the generic response message stays truthful either way.
     */
    private function sendResetEmail(string $toEmail, string $resetLink): void
    {
        $emailConfig = config('Email');

        if (empty($emailConfig->fromEmail)) {
            log_message('info', 'Password reset email not sent: email.fromEmail is not configured.');

            return;
        }

        try {
            $email = Services::email();
            $email->setFrom($emailConfig->fromEmail, $emailConfig->fromName ?: 'Business Admin Starter');
            $email->setTo($toEmail);
            $email->setSubject('Reset your password');
            $email->setMessage(
                "Hello,\n\n"
                . "We received a request to reset your password. Use the link below within 1 hour:\n\n"
                . $resetLink . "\n\n"
                . "If you did not request this, you can ignore this email.\n"
            );
            $email->send();
        } catch (Throwable $e) {
            log_message('error', 'Password reset email failed: ' . $e->getMessage());
        }
    }
}
