<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class LoginController extends Controller
{
    public function login()
    {
        return view('login');
    }

    // Memproses login
    public function login_process()
    {
        $session = session();

        // Batasi percobaan login: maksimal 5 kali per menit untuk satu alamat IP
        $throttler = \Config\Services::throttler();
        if (! $throttler->check('login_' . md5($this->request->getIPAddress()), 5, MINUTE)) {
            $session->setFlashdata('error', 'Terlalu banyak percobaan login. Coba lagi satu menit lagi.');
            return redirect()->to('/login');
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $model = new UserModel();
        $user  = $model->where('username', $username)->first();

        if ($user && $this->verifyPassword($model, $user, $password)) {
            // Buat ID sesi baru agar sesi lama tidak bisa dipakai ulang (session fixation)
            $session->regenerate(true);
            $session->set([
                'isLoggedIn' => true,
                'username'   => $user['username'],
                'role'       => $user['role'],
                'user_id'    => $user['id'],
            ]);

            return redirect()->to($user['role'] === 'admin' ? '/admin/dashboard' : '/user/topup');
        }

        // Pesan sama untuk username salah dan password salah
        $session->setFlashdata('error', 'Username atau password salah');
        return redirect()->to('/login');
    }

    /**
     * Memeriksa password. Akun lama yang masih menyimpan password polos
     * diterima sekali, lalu otomatis diubah menjadi hash saat berhasil login.
     */
    private function verifyPassword(UserModel $model, array $user, string $password): bool
    {
        $stored = (string) $user['password'];
        $isHash = password_get_info($stored)['algo'] !== null;

        $valid = $isHash
            ? password_verify($password, $stored)
            : hash_equals($stored, $password);

        if ($valid && (! $isHash || password_needs_rehash($stored, PASSWORD_DEFAULT))) {
            $model->update($user['id'], ['password' => password_hash($password, PASSWORD_DEFAULT)]);
        }

        return $valid;
    }

    // Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    public function register()
    {
        return view('register');
    }

    // Memproses pendaftaran
    public function register_process()
    {
        $session = session();
        $model   = new UserModel();

        $rules = [
            'name'             => 'required|min_length[3]|max_length[100]',
            'email'            => 'required|valid_email|max_length[150]',
            'username'         => 'required|alpha_numeric_punct|min_length[4]|max_length[50]',
            'password'         => 'required|min_length[8]|max_length[72]',
            'confirm_password' => 'required|matches[password]',
        ];

        if (! $this->validate($rules)) {
            $session->setFlashdata('error', implode(' ', $this->validator->getErrors()));
            return redirect()->to('/register')->withInput();
        }

        $username = trim((string) $this->request->getPost('username'));
        $email    = trim((string) $this->request->getPost('email'));

        if ($model->where('username', $username)->first()) {
            $session->setFlashdata('error', 'Username sudah digunakan');
            return redirect()->to('/register')->withInput();
        }

        if ($model->where('email', $email)->first()) {
            $session->setFlashdata('error', 'Email sudah digunakan');
            return redirect()->to('/register')->withInput();
        }

        $saved = $model->save([
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => $email,
            'username' => $username,
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'user', // peran selalu "user"; admin dibuat manual oleh pengelola
        ]);

        if ($saved) {
            $session->setFlashdata('success', 'Registrasi berhasil, silakan login');
            return redirect()->to('/login');
        }

        $session->setFlashdata('error', 'Registrasi gagal, coba lagi');
        return redirect()->to('/register')->withInput();
    }
}
