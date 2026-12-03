<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\RoleModel;
use App\Models\UserModel;

/** Kelola pengguna & role (FR-005, FR-007) - khusus Super Admin. */
class UserController extends BaseController
{
    public function index()
    {
        $role  = (string) $this->request->getGet('role');
        $model = model(UserModel::class)->withRole();
        if ($role !== '') {
            $model->where('roles.role_name', $role);
        }
        return $this->render('admin/users/index', [
            'title' => 'Data Pengguna',
            'users' => $model->orderBy('users.created_at', 'DESC')->findAll(),
            'roles' => model(RoleModel::class)->findAll(),
            'role'  => $role,
        ]);
    }

    public function new()
    {
        return $this->render('admin/users/form', ['title' => 'Tambah Pengguna', 'u' => null, 'roles' => model(RoleModel::class)->findAll()]);
    }

    public function create()
    {
        $rules = $this->rules() + ['email' => 'required|valid_email|is_unique[users.email]', 'password' => 'required|min_length[8]|max_length[72]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->collect();
        $data['password'] = password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT);
        model(UserModel::class)->insert($data);
        log_activity('user.create', "Membuat pengguna {$data['email']}");

        return redirect()->to('/admin/users')->with('success', 'Pengguna ditambahkan.');
    }

    public function edit(int $id)
    {
        $u = model(UserModel::class)->find($id) ?? $this->notFound();
        return $this->render('admin/users/form', ['title' => 'Ubah Pengguna', 'u' => $u, 'roles' => model(RoleModel::class)->findAll()]);
    }

    public function update(int $id)
    {
        model(UserModel::class)->find($id) ?? $this->notFound();
        $rules = $this->rules() + ['email' => "required|valid_email|is_unique[users.email,id,{$id}]", 'password' => 'permit_empty|min_length[8]|max_length[72]'];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = $this->collect();
        if ($id === $this->user['id']) {
            unset($data['role_id'], $data['status']); // admin tidak dapat menurunkan/menonaktifkan dirinya sendiri
        }
        if ($pw = (string) $this->request->getPost('password')) {
            $data['password'] = password_hash($pw, PASSWORD_DEFAULT);
        }
        model(UserModel::class)->update($id, $data);
        log_activity('user.update', "Mengubah pengguna #{$id}");

        return redirect()->to('/admin/users')->with('success', 'Data pengguna diperbarui.');
    }

    public function toggle(int $id)
    {
        if ($id === $this->user['id']) {
            return redirect()->back()->with('error', 'Tidak dapat menonaktifkan akun sendiri.');
        }
        $u = model(UserModel::class)->find($id) ?? $this->notFound();
        $status = $u['status'] === 'active' ? 'inactive' : 'active';
        model(UserModel::class)->update($id, ['status' => $status]);
        log_activity('user.toggle', "Akun {$u['email']} menjadi {$status}");

        return redirect()->back()->with('success', "Akun {$u['name']} " . ($status === 'active' ? 'diaktifkan' : 'dinonaktifkan') . '.');
    }

    public function delete(int $id)
    {
        if ($id === $this->user['id']) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun sendiri.');
        }
        $u = model(UserModel::class)->find($id) ?? $this->notFound();
        model(UserModel::class)->delete($id); // soft delete: histori transaksi tetap aman
        log_activity('user.delete', "Menghapus pengguna {$u['email']}");

        return redirect()->back()->with('success', 'Pengguna dihapus.');
    }

    private function rules(): array
    {
        return [
            'name'    => 'required|min_length[3]|max_length[100]',
            'role_id' => 'required|is_not_unique[roles.id]',
            'phone'   => 'permit_empty|regex_match[/^[0-9+\-\s]{8,20}$/]',
            'status'  => 'required|in_list[active,inactive]',
        ];
    }

    private function collect(): array
    {
        return [
            'name'    => trim((string) $this->request->getPost('name')),
            'email'   => strtolower(trim((string) $this->request->getPost('email'))),
            'role_id' => (int) $this->request->getPost('role_id'),
            'phone'   => $this->request->getPost('phone') ?: null,
            'status'  => (string) $this->request->getPost('status'),
        ];
    }
}
