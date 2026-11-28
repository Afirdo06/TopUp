<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    /**
     * Pemakaian di Routes: 'auth' (harus login) atau 'auth:admin' (harus admin).
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (! $session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        if (is_array($arguments) && in_array('admin', $arguments, true)) {
            // Peran dibaca dari database, bukan dari sesi, supaya pencabutan hak admin langsung berlaku
            $user = (new UserModel())->find($session->get('user_id'));

            if (! $user || $user['role'] !== 'admin') {
                return redirect()->to('/user/topup')->with('error', 'Anda tidak memiliki akses ke halaman admin.');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
