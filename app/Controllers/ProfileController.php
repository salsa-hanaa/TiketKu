<?php

namespace App\Controllers;

use App\Models\ActivityLogModel;
use App\Models\UserModel;

/** Profil, ubah password, riwayat aktivitas (semua role). */
class ProfileController extends BaseController
{
    public function index()
    {
        return $this->render($this->user['role'] === 'customer' ? 'customer/profile' : 'admin/profile', [
            'title'      => 'Profil Saya',
            'profile'    => model(UserModel::class)->find($this->user['id']),
            'activities' => model(ActivityLogModel::class)->where('user_id', $this->user['id'])->orderBy('id', 'DESC')->findAll(10),
        ]);
    }

    public function update()
    {
        $rules = [
            'name'  => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|is_unique[users.email,id,{$this->user['id']}]",
            'phone' => 'permit_empty|regex_match[/^[0-9+\-\s]{8,20}$/]',
        ];
        if (! $this->validate($rules, ['email' => ['is_unique' => 'Email sudah dipakai akun lain.']])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'name'  => trim((string) $this->request->getPost('name')),
            'email' => strtolower(trim((string) $this->request->getPost('email'))),
            'phone' => $this->request->getPost('phone') ?: null,
        ];
        model(UserModel::class)->update($this->user['id'], $data);
        session()->set('user', array_merge($this->user, ['name' => $data['name'], 'email' => $data['email']]));
        log_activity('profile.update', 'Memperbarui profil');

        return redirect()->back()->with('success', 'Profil diperbarui.');
    }

    public function password()
    {
        $rules = [
            'current_password' => 'required',
            'password'         => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        $user = model(UserModel::class)->find($this->user['id']);
        if (! password_verify((string) $this->request->getPost('current_password'), $user['password'])) {
            return redirect()->back()->with('error', 'Password saat ini salah.');
        }
        model(UserModel::class)->update($user['id'], ['password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT)]);
        log_activity('profile.password', 'Mengubah password');

        return redirect()->back()->with('success', 'Password berhasil diubah.');
    }
}
