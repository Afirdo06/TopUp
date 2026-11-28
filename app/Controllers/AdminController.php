<?php

namespace App\Controllers;

use App\Models\GameModel;
use App\Models\PackageModel;
use App\Models\TransactionModel;
use CodeIgniter\Controller;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Seluruh route controller ini dilindungi filter 'auth:admin' (lihat app/Config/Routes.php).
 */
class AdminController extends Controller
{
    private const GAMBAR_MAKS_KB = 2048;

    // Dashboard admin
    public function dashboard()
    {
        $games = (new GameModel())->findAll();

        // Petakan id game -> nama sekali saja (menghindari query per paket)
        $namaGame = array_column($games, 'name', 'id');

        $packages = (new PackageModel())->findAll();
        foreach ($packages as &$package) {
            $package['game_name'] = $namaGame[$package['game_id']] ?? 'Game Tidak Ditemukan';
        }
        unset($package);

        return view('admin/dashboard', [
            'games'        => $games,
            'packages'     => $packages,
            'transactions' => (new TransactionModel())->findAll(),
        ]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }

    // Daftar game
    public function manageGames()
    {
        return view('admin/manage_games', ['games' => (new GameModel())->findAll()]);
    }

    public function addGame()
    {
        return view('admin/games/add');
    }

    // Simpan game baru
    public function saveGame()
    {
        $name  = trim((string) $this->request->getPost('name'));
        $image = $this->request->getFile('image');

        if ($name === '' || mb_strlen($name) > 100 || ! $image || ! $image->isValid()) {
            session()->setFlashdata('error', 'Isi nama game (maks. 100 karakter) dan pilih gambar yang valid.');
            return redirect()->to('/admin/games/add')->withInput();
        }

        $namaBerkas = $this->simpanGambar($image);
        if ($namaBerkas === null) {
            session()->setFlashdata('error', 'Gambar harus berformat JPG, PNG, atau WEBP dengan ukuran maksimal 2 MB.');
            return redirect()->to('/admin/games/add')->withInput();
        }

        if ((new GameModel())->save(['name' => $name, 'image' => $namaBerkas])) {
            return redirect()->to('/admin/manage_games');
        }

        session()->setFlashdata('error', 'Gagal menyimpan game.');
        return redirect()->to('/admin/games/add');
    }

    // Form edit game
    public function editGame($id)
    {
        $game = (new GameModel())->find($id);

        if (! $game) {
            throw PageNotFoundException::forPageNotFound('Game tidak ditemukan');
        }

        return view('admin/games/edit', ['game' => $game]);
    }

    // Update game
    public function updateGame($id)
    {
        $gameModel = new GameModel();
        $game      = $gameModel->find($id);

        if (! $game) {
            throw PageNotFoundException::forPageNotFound('Game tidak ditemukan');
        }

        $name = trim((string) $this->request->getPost('name'));
        if ($name === '' || mb_strlen($name) > 100) {
            session()->setFlashdata('error', 'Nama game wajib diisi (maks. 100 karakter).');
            return redirect()->back()->withInput();
        }

        $namaBerkas = $game['image'];
        $image      = $this->request->getFile('image');

        if ($image && $image->isValid() && ! $image->hasMoved()) {
            $baru = $this->simpanGambar($image);
            if ($baru === null) {
                session()->setFlashdata('error', 'Gambar harus berformat JPG, PNG, atau WEBP dengan ukuran maksimal 2 MB.');
                return redirect()->back()->withInput();
            }
            $this->hapusGambar($game['image']);
            $namaBerkas = $baru;
        }

        $gameModel->update($id, ['name' => $name, 'image' => $namaBerkas]);

        return redirect()->to('/admin/manage_games');
    }

    // Hapus game (hanya lewat POST)
    public function deleteGame($id)
    {
        $gameModel = new GameModel();
        $game      = $gameModel->find($id);

        if ($game) {
            $this->hapusGambar($game['image']);
            $gameModel->delete($id);
        }

        return redirect()->to('/admin/manage_games');
    }

    // Daftar game untuk memilih paket
    public function managePackages($game_id = null)
    {
        $gameModel = new GameModel();

        if ($game_id === null) {
            return view('admin/manage_packages', ['games' => $gameModel->findAll()]);
        }

        $game = $gameModel->find($game_id);
        if (! $game) {
            throw PageNotFoundException::forPageNotFound("Game dengan ID $game_id tidak ditemukan");
        }

        return view('admin/manage_packages', [
            'game'     => $game,
            'packages' => (new PackageModel())->where('game_id', $game_id)->findAll(),
        ]);
    }

    public function manageItems($game_id)
    {
        $game = (new GameModel())->find($game_id);

        if (! $game) {
            return redirect()->to('/admin/manage_packages')->with('error', 'Game tidak ditemukan.');
        }

        return view('admin/packages/manage_items', [
            'game'     => $game,
            'packages' => (new PackageModel())->where('game_id', $game_id)->findAll(),
        ]);
    }

    public function addPackage($game_id)
    {
        $game = (new GameModel())->find($game_id);

        if (! $game) {
            return redirect()->to('/admin/manage_packages')->with('error', 'Game tidak ditemukan');
        }

        return view('admin/packages/add_package', ['game' => $game]);
    }

    public function savePackage()
    {
        if (! $this->validate([
            'package_name'  => 'required|min_length[3]|max_length[100]',
            'price'         => 'required|numeric|greater_than_equal_to[0]',
            'currency_type' => 'required|in_list[IDR,USD]',
            'game_id'       => 'required|is_natural_no_zero',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Tolong isi semua data dengan benar.');
        }

        $game_id = (int) $this->request->getPost('game_id');

        if (! (new GameModel())->find($game_id)) {
            return redirect()->to('/admin/manage_packages')->with('error', 'Game tidak ditemukan.');
        }

        (new PackageModel())->save([
            'package_name'  => trim((string) $this->request->getPost('package_name')),
            'price'         => $this->request->getPost('price'),
            'currency_type' => $this->request->getPost('currency_type'),
            'game_id'       => $game_id,
        ]);

        return redirect()->to('/admin/packages/manage_items/' . $game_id)
                         ->with('success', 'Paket berhasil ditambahkan.');
    }

    public function editPackage($id)
    {
        $package = (new PackageModel())->find($id);

        if (! $package) {
            throw PageNotFoundException::forPageNotFound('Paket tidak ditemukan');
        }

        return view('admin/packages/edit_package', [
            'package' => $package,
            'game_id' => $package['game_id'],
        ]);
    }

    public function updatePackage($id)
    {
        $packageModel = new PackageModel();
        $package      = $packageModel->find($id);

        if (! $package) {
            throw PageNotFoundException::forPageNotFound('Paket tidak ditemukan');
        }

        if (! $this->validate([
            'package_name'  => 'required|min_length[3]|max_length[100]',
            'price'         => 'required|numeric|greater_than_equal_to[0]',
            'currency_type' => 'required|in_list[IDR,USD]',
        ])) {
            return redirect()->back()->withInput()->with('error', 'Data tidak valid');
        }

        $packageModel->update($id, [
            'package_name'  => trim((string) $this->request->getPost('package_name')),
            'price'         => $this->request->getPost('price'),
            'currency_type' => $this->request->getPost('currency_type'),
        ]);

        return redirect()->to('/admin/packages/manage_items/' . $package['game_id'])
                         ->with('success', 'Paket berhasil diperbarui');
    }

    // Hapus paket (hanya lewat POST)
    public function delete($id)
    {
        $packageModel = new PackageModel();
        $package      = $packageModel->find($id);

        if (! $package) {
            return redirect()->back()->with('error', 'Paket tidak ditemukan.');
        }

        if ($packageModel->delete($id)) {
            return redirect()->to('/admin/packages/manage_items/' . $package['game_id'])
                             ->with('success', 'Paket berhasil dihapus.');
        }

        return redirect()->back()->with('error', 'Gagal menghapus paket.');
    }

    /**
     * Menyimpan gambar game dengan nama acak. Hanya JPG, PNG, WEBP (maks. 2 MB),
     * diperiksa dari ekstensi DAN isi berkas. Mengembalikan nama berkas atau null.
     */
    private function simpanGambar(UploadedFile $berkas): ?string
    {
        $diizinkan = ['jpg', 'jpeg', 'png', 'webp'];
        $mime      = ['image/jpeg', 'image/png', 'image/webp'];

        if (! $berkas->isValid()
            || $berkas->getSizeByUnit('kb') > self::GAMBAR_MAKS_KB
            || ! in_array(strtolower($berkas->getExtension()), $diizinkan, true)
            || ! in_array($berkas->getMimeType(), $mime, true)
            || @getimagesize($berkas->getTempName()) === false) {
            return null;
        }

        $nama = $berkas->getRandomName();
        $berkas->move(FCPATH . 'uploads', $nama);

        return $nama;
    }

    // Menghapus berkas gambar hanya jika berada di dalam folder uploads
    private function hapusGambar(?string $nama): void
    {
        if (! $nama) {
            return;
        }

        $path = FCPATH . 'uploads/' . basename($nama);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
