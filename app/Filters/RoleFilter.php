<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Role-Based Access Control (FR-006).
 * Pemakaian di routes: ['filter' => 'role:admin,organizer']
 */
class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');
        if (! $user) {
            // POST (mis. form pilih tiket) tidak bisa diulang: kembalikan ke halaman asal
            session()->set('redirect_after_login', strtolower($request->getMethod()) === 'post' ? previous_url() : current_url());
            return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Akun yang dinonaktifkan admin langsung kehilangan akses
        $fresh = model(\App\Models\UserModel::class)->find($user['id']);
        if (! $fresh || $fresh['status'] !== 'active') {
            session()->destroy();
            return redirect()->to('/login')->with('error', 'Akun Anda tidak aktif.');
        }

        $allowed = (array) ($arguments ?? []);
        if ($allowed !== [] && ! in_array($user['role'], $allowed, true)) {
            if ($request->isAJAX()) {
                return service('response')->setStatusCode(403)->setJSON(['message' => 'Akses ditolak']);
            }
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Anda tidak memiliki akses ke halaman ini.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
