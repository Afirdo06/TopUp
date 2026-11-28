<?php

namespace App\Controllers;

use App\Models\GameModel;
use App\Models\PackageModel;
use App\Models\TransactionModel;
use CodeIgniter\Controller;
use CodeIgniter\Exceptions\PageNotFoundException;

class UserController extends Controller
{
    // Metode pembayaran yang diterima (harus sama dengan form di views/user/topup_game.php)
    private const METODE_BAYAR = 'qris,dana,ovo,gopay,alfamart,indomart,indomaret,transfer_bank,bank_transfer,credit_card,bni,bri,bca';

    // Halaman daftar game
    public function topup()
    {
        return view('user/topup', [
            'title' => 'Top-up Game',
            'cari'  => true,
            'games' => (new GameModel())->findAll(),
        ]);
    }

    // Halaman pilih paket untuk satu game
    public function topup_game($game_id)
    {
        $game = (new GameModel())->find($game_id);

        if (! $game) {
            throw PageNotFoundException::forPageNotFound('Game tidak ditemukan');
        }

        $packages = (new PackageModel())->where('game_id', $game_id)->findAll();

        // Paket dengan ID 2 sengaja disembunyikan (aturan dari kode sebelumnya)
        $packages = array_values(array_filter($packages, static fn ($package) => $package['id'] != 2));

        return view('user/topup_game', [
            'title'        => 'Top-up ' . $game['name'],
            'game'         => $game,
            'packages'     => $packages,
            'game_id'      => $game_id,
            'game_user_id' => session()->get('game_user_id') ?? '',
        ]);
    }

    // Memproses pesanan top-up (mendukung permintaan AJAX)
    public function topup_process()
    {
        $isAjax  = $this->request->isAJAX();
        $game_id = (int) $this->request->getPost('game_id');
        $kembali = $game_id > 0 ? '/user/topup_game/' . $game_id : '/user/topup';

        $fail = function (string $pesan) use ($isAjax, $kembali) {
            if ($isAjax) {
                return $this->response->setStatusCode(422)->setJSON(['success' => false, 'message' => $pesan]);
            }
            session()->setFlashdata('error', $pesan);
            return redirect()->to($kembali)->withInput();
        };

        if (! $this->validate([
            'game_id'        => 'required|is_natural_no_zero',
            'package_id'     => 'required|is_natural_no_zero',
            'username_game'  => 'required|max_length[100]',
            'game_user_id'   => 'required|max_length[50]',
            'payment_method' => 'required|in_list[' . self::METODE_BAYAR . ']',
            'email'          => 'required|valid_email|max_length[150]',
        ])) {
            return $fail('Semua field harus diisi dengan benar.');
        }

        // Game dan paket harus ada, dan paket harus milik game tersebut
        $package = (new PackageModel())->find($this->request->getPost('package_id'));
        if (! (new GameModel())->find($game_id) || ! $package || (int) $package['game_id'] !== $game_id) {
            return $fail('Paket tidak sesuai dengan game yang dipilih.');
        }

        $data = [
            'user_id'        => session()->get('user_id'), // selalu dari sesi, bukan dari input
            'game_id'        => $game_id,
            'package_id'     => $package['id'],
            'username_game'  => trim((string) $this->request->getPost('username_game')),
            'game_user_id'   => trim((string) $this->request->getPost('game_user_id')),
            'payment_method' => $this->request->getPost('payment_method'),
            'email'          => trim((string) $this->request->getPost('email')),
            'created_at'     => date('Y-m-d H:i:s'),
        ];

        if ((new TransactionModel())->save($data)) {
            if ($isAjax) {
                return $this->response->setJSON(['success' => true, 'message' => 'Top-up berhasil!']);
            }
            session()->setFlashdata('success', 'Top-up berhasil! Silakan lanjutkan pembayaran.');
            return redirect()->to($kembali);
        }

        log_message('error', 'Gagal menyimpan transaksi untuk user_id ' . $data['user_id']);
        return $fail('Terjadi kesalahan saat menyimpan data. Coba lagi nanti.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
