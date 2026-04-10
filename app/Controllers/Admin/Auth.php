<?php

namespace App\Controllers\Admin;

use CodeIgniter\Controller;
use Config\Services;
use App\Models\UserModel;
use App\Models\PasswordResetModel;

class Auth extends Controller
{
    public function login()
    {
        return view('admin/auth/login', [
            'title' => 'Login',
        ]);
    }

    public function attempt()
    {
        $identity = trim((string) $this->request->getPost('identity'));
        $password = (string) $this->request->getPost('password');

        $m = new UserModel();
        $user = $m->verifyLogin($identity, $password);

        if (! $user) {
            return redirect()->back()->withInput()->with('error', 'Invalid credentials.');
        }

        session()->set('admin_user_id', $user['id']);
        $m->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        $return = $this->request->getGet('return');
        return redirect()->to($return ?: '/admin');
    }

    public function forgot()
    {
        return view('admin/auth/forgot', [
            'title' => 'Password Reset',
        ]);
    }

    public function sendReset()
    {
        $identity = trim((string) $this->request->getPost('identity'));

        // Always show the same message to prevent account enumeration.
        $generic = 'If an account exists for that email/username, you will receive a reset email shortly.';

        if ($identity === '') {
            return redirect()->back()->with('error', 'Please enter your email or username.');
        }

        $userModel = new UserModel();
        $user = $userModel->groupStart()
            ->where('email', $identity)
            ->orWhere('username', $identity)
            ->groupEnd()
            ->first();

        if (! $user || empty($user['is_active']) || empty($user['email'])) {
            return redirect()->to('/admin/forgot')->with('success', $generic);
        }

        // Generate a URL-safe token (store only a hash)
        $token = rtrim(strtr(base64_encode(random_bytes(32)), '+/', '-_'), '=');
        $expiresAt = (new \DateTimeImmutable('now'))->modify('+60 minutes');

        $resetModel = new PasswordResetModel();
        $resetModel->createToken(
            (int) $user['id'],
            (string) $user['email'],
            $token,
            $expiresAt,
            [
                'ip_address' => $this->request->getIPAddress(),
                'user_agent' => (string) $this->request->getUserAgent(),
            ]
        );

        $resetUrl = rtrim((string) config('App')->baseURL, '/') . '/admin/reset/' . $token;

        // Send email (best-effort)
        try {
            $email = Services::email();

            // Optional env overrides (safe defaults)
            $fromEmail = env('email.fromEmail', 'no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'example.com'));
            $fromName  = env('email.fromName', 'Site Admin');

            $email->setFrom($fromEmail, $fromName);
            $email->setTo($user['email']);
            $email->setSubject('Password Reset');
            $email->setMailType('html');
            $email->setMessage(view('emails/password_reset', [
                'user' => $user,
                'resetUrl' => $resetUrl,
                'expiresAt' => $expiresAt,
            ]));

            $email->send();
        } catch (\Throwable $e) {
            // In development, help the admin by showing the URL if email fails.
            if (env('CI_ENVIRONMENT', 'production') === 'development') {
                return redirect()->to('/admin/forgot')->with('success', $generic . ' (Dev reset link: ' . $resetUrl . ')');
            }
        }

        return redirect()->to('/admin/forgot')->with('success', $generic);
    }

    public function reset(string $token)
    {
        return view('admin/auth/reset', [
            'title' => 'Set a New Password',
            'token' => $token,
        ]);
    }

    public function doReset(string $token)
    {
        $password = (string) $this->request->getPost('password');
        $confirm  = (string) $this->request->getPost('password_confirm');

        if (strlen($password) < 8) {
            return redirect()->back()->with('error', 'Password must be at least 8 characters.')->withInput();
        }
        if ($password !== $confirm) {
            return redirect()->back()->with('error', 'Passwords do not match.')->withInput();
        }

        $resetModel = new PasswordResetModel();
        $row = $resetModel->findValidByToken($token);
        if (! $row) {
            return redirect()->to('/admin/forgot')->with('error', 'That reset link is invalid or expired.');
        }

        $userModel = new UserModel();
        $user = $userModel->find((int) $row['user_id']);
        if (! $user) {
            return redirect()->to('/admin/forgot')->with('error', 'That reset link is invalid or expired.');
        }

        $userModel->setPassword((int) $user['id'], $password);
        $resetModel->markUsed((int) $row['id']);

        return redirect()->to('/admin/login')->with('success', 'Password updated. Please sign in.');
    }

    public function logout()
    {
        session()->remove('admin_user_id');
        return redirect()->to('/admin/login')->with('success', 'Signed out.');
    }
}
