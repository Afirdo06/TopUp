<?php
/**
 * Layout area admin. Variabel yang diisi tiap halaman lewat $this->setVar():
 *   $title  judul tab,  $menu  menu aktif: dashboard | games | packages | transactions
 */
$menu = $menu ?? '';
$nama = (string) session()->get('username');
$item = [
    'dashboard'    => ['/admin/dashboard',     'fa-chart-pie',     'Dashboard'],
    'games'        => ['/admin/manage_games',  'fa-gamepad',       'Game'],
    'packages'     => ['/admin/manage_packages', 'fa-boxes-stacked', 'Paket'],
    'transactions' => ['/admin/transactions',  'fa-receipt',       'Transaksi'],
];
$pesanError = session()->getFlashdata('error');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($title ?? 'Admin') ?> | Admin TopUp</title>
    <meta name="robots" content="noindex">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('assets/css/shop.css') ?>">
</head>
<body class="admin">
<div class="adm">
    <aside class="adm-side">
        <a class="brand" href="<?= base_url('/admin/dashboard') ?>">
            <span class="brand-mark"><i class="fa-solid fa-bolt"></i></span><span>Top<em>Up</em></span>
        </a>
        <div class="adm-me">
            <span class="av"><?= esc(mb_substr($nama, 0, 1)) ?></span>
            <div><b><?= esc($nama) ?></b><small>Administrator</small></div>
        </div>
        <nav class="adm-nav" aria-label="Menu admin">
            <?php foreach ($item as $kode => [$url, $ikon, $label]): ?>
                <a href="<?= esc($url) ?>" class="<?= $menu === $kode ? 'on' : '' ?>" <?= $menu === $kode ? 'aria-current="page"' : '' ?>>
                    <i class="fa-solid <?= esc($ikon) ?>"></i><?= esc($label) ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="adm-bottom">
            <a class="btn btn-ghost btn-sm" href="<?= base_url('/') ?>" target="_blank" rel="noopener"><i class="fa-solid fa-arrow-up-right-from-square"></i> Lihat toko</a>
            <a class="btn btn-danger btn-sm" href="<?= base_url('/admin/logout') ?>"><i class="fa-solid fa-right-from-bracket"></i> Keluar</a>
        </div>
    </aside>

    <main class="adm-main">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success" role="status"><i class="fa-solid fa-circle-check"></i><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>
        <?php if ($pesanError): ?>
            <div class="alert alert-error" role="alert"><i class="fa-solid fa-circle-exclamation"></i><?= esc(is_array($pesanError) ? implode(' ', $pesanError) : $pesanError) ?></div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>

        <p class="adm-foot">10122491 &middot; Afirdo Ridwan Pakpahan &middot; IF-5</p>
    </main>
</div>
<?= $this->renderSection('scripts') ?>
</body>
</html>
