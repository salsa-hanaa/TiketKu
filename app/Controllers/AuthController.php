<?php

namespace App\Controllers;

use App\Models\RoleModel;
use App\Models\UserModel;

/** Registrasi, login, logout, lupa & reset password (FR-001..FR-004). */
class AuthController extends BaseController
{
    public function login()
    {
        return $this->render('auth/login', ['title' => 'Masuk']);
    }

    public function processLogin()
    {
        $rules = ['email' => 'required|valid_email', 'password' => 'required'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Batasi percobaan login (5x / 5 menit per IP + email)
        $key      = 'login_' . md5($this->request->getIPAddress() . strtolower((string) $this->request->getPost('email')));
        $attempts = (int) cache($key);
        if ($attempts >= 5) {
            return redirect()->back()->withInput()->with('error', 'Terlalu banyak percobaan login. Coba lagi dalam 5 menit.');
        }

        $user = model(UserModel::class)->findByEmail((string) $this->request->getPost('email'));
        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            cache()->save($key, $attempts + 1, 300);
            log_activity('auth.login_failed', 'Login gagal untuk ' . $this->request->getPost('email'), $user['id'] ?? null);
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }
        if ($user['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda dinonaktifkan. Hubungi admin.');
        }

        cache()->delete($key);
        if (password_needs_rehash($user['password'], PASSWORD_DEFAULT)) {
            model(UserModel::class)->update($user['id'], ['password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT)]);
        }
        model(UserModel::class)->update($user['id'], ['last_login_at' => date('Y-m-d H:i:s')]);

        session()->regenerate(true); // cegah session fixation
        session()->set('user', [
            'id'    => (int) $user['id'],
            'name'  => $user['name'],
            'email' => $user['email'],
            'role'  => $user['role_name'],
        ]);
        log_activity('auth.login', 'Login berhasil', (int) $user['id']);

        $target = session()->get('redirect_after_login');
        session()->remove('redirect_after_login');
        if (! $target || ! str_starts_with($target, base_url())) {
            $target = $user['role_name'] === 'customer' ? base_url('customer/dashboard') : base_url('admin/dashboard');
        }

        return redirect()->to($target)->with('success', 'Selamat datang, ' . $user['name'] . '!');
    }

    public function register()
    {
        return $this->render('auth/register', ['title' => 'Daftar Akun']);
    }

    public function processRegister()
    {
        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'phone'            => 'permit_empty|regex_match[/^[0-9+\-\s]{8,20}$/]',
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];
        $messages = [
            'email'            => ['is_unique' => 'Email sudah terdaftar.'],
            'password_confirm' => ['matches' => 'Konfirmasi password tidak sama.'],
            'phone'            => ['regex_match' => 'Format nomor telepon tidak valid.'],
        ];
        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $roleId = model(RoleModel::class)->where('role_name', 'customer')->first()['id'];
        $id     = model(UserModel::class)->insert([
            'role_id'  => $roleId,
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'    => $this->request->getPost('phone') ?: null,
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'status'   => 'active',
        ]);
        log_activity('auth.register', 'Registrasi akun customer', (int) $id);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function logout()
    {
        if ($this->user) {
            log_activity('auth.logout', 'Logout', $this->user['id']);
        }
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah logout.');
    }

    public function forgot()
    {
        return $this->render('auth/forgot', ['title' => 'Lupa Password']);
    }

    public function processForgot()
    {
        if (! $this->validate(['email' => 'required|valid_email'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $user = model(UserModel::class)->findByEmail((string) $this->request->getPost('email'));
        $flash = 'Jika email terdaftar, tautan reset password telah dikirim.';

        if ($user && $user['status'] === 'active') {
            $token = bin2hex(random_bytes(32));
            model(UserModel::class)->update($user['id'], [
                'reset_token'      => hash('sha256', $token),
                'reset_expires_at' => date('Y-m-d H:i:s', time() + 3600),
            ]);
            $link = base_url('reset-password/' . $token);
            $sent = service('notificationService')->sendResetLink($user, $link);
            log_activity('auth.forgot', 'Permintaan reset password', (int) $user['id']);

            if (! $sent && ENVIRONMENT === 'development') {
                // Email belum dikonfigurasi: tampilkan link HANYA di mode development
                $flash .= ' [DEV] Email belum dikonfigurasi, gunakan tautan ini: ' . $link;
            }
        }

        return redirect()->to('/forgot-password')->with('success', $flash);
    }

    public function reset(string $token)
    {
        if (! $this->findByToken($token)) {
            return redirect()->to('/forgot-password')->with('error', 'Tautan reset tidak valid atau sudah kedaluwarsa.');
        }
        return $this->render('auth/reset', ['title' => 'Reset Password', 'token' => $token]);
    }

    public function processReset()
    {
        $token = (string) $this->request->getPost('token');
        $user  = $this->findByToken($token);
        if (! $user) {
            return redirect()->to('/forgot-password')->with('error', 'Tautan reset tidak valid atau sudah kedaluwarsa.');
        }
        if (! $this->validate(['password' => 'required|min_length[8]|max_length[72]', 'password_confirm' => 'required|matches[password]'])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        model(UserModel::class)->update($user['id'], [
            'password'         => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'reset_token'      => null,
            'reset_expires_at' => null,
        ]);
        log_activity('auth.reset', 'Password direset', (int) $user['id']);

        return redirect()->to('/login')->with('success', 'Password berhasil diubah. Silakan login.');
    }

    private function findByToken(string $token): ?array
    {
        if (! preg_match('/^[a-f0-9]{64}$/', $token)) {
            return null;
        }
        return model(UserModel::class)->where('reset_token', hash('sha256', $token))
            ->where('reset_expires_at >', date('Y-m-d H:i:s'))->first();
    }
}
