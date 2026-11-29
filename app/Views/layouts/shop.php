<?php
/**
 * Layout bersama halaman pengguna, login, dan daftar.
 * Variabel opsional: $title (judul halaman), $cari (true = tampilkan kotak cari).
 */
$masuk = (bool) session()->get('isLoggedIn');
$nama  = (string) session()->get('username');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'TopUp') ?> | TopUp</title>
    <meta name="description" content="Top-up game cepat dan aman: pilih game, pilih nominal, bayar, selesai.">
    <meta name="theme-color" content="#0b1020">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/shop.css') ?>">
</head>
<body>
    <header class="site-header">
        <div class="wrap header-in">
            <a class="brand" href="<?= base_url('/') ?>" aria-label="TopUp, ke beranda">
                <span class="brand-mark"><i class="fa-solid fa-bolt"></i></span>
                <span>Top<em>Up</em></span>
            </a>

            <?php if (! empty($cari)): ?>
                <label class="search">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="search" id="cariGame" placeholder="Cari game..." autocomplete="off" aria-label="Cari game">
                </label>
            <?php endif; ?>

            <div class="header-actions">
                <?php if ($masuk): ?>
                    <span class="chip-user"><span class="av"><?= esc(mb_substr($nama, 0, 1)) ?></span><span class="nm"><?= esc($nama) ?></span></span>
                    <a class="btn btn-ghost btn-sm" href="<?= base_url('user/logout') ?>"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
                <?php else: ?>
                    <a class="btn btn-ghost btn-sm" href="<?= base_url('login') ?>">Masuk</a>
                    <a class="btn btn-primary btn-sm" href="<?= base_url('register') ?>">Daftar</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="site-footer">
        <div class="wrap footer-in">
            <span>&copy; <?= date('Y') ?> TopUp &middot; Proyek perkuliahan</span>
            <span>10122491 &middot; Afirdo Ridwan Pakpahan &middot; IF-5</span>
        </div>
    </footer>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
