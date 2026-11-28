<?php $this->setVar('title', 'Masuk') ?>
<?= $this->extend('layouts/shop') ?>

<?= $this->section('content') ?>
<div class="wrap auth">
    <div class="auth-card">
        <a class="brand" href="<?= base_url('/') ?>"><span class="brand-mark"><i class="fa-solid fa-bolt"></i></span><span>Top<em>Up</em></span></a>
        <h1>Masuk ke akunmu</h1>
        <p class="sub">Lanjutkan top-up game favoritmu.</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error" role="alert"><i class="fa-solid fa-circle-exclamation"></i><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success" role="status"><i class="fa-solid fa-circle-check"></i><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="post">
            <?= csrf_field() ?>
            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Masukkan username" autocomplete="username" required autofocus>
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <div class="pw">
                    <input type="password" id="password" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                    <button type="button" id="lihat" aria-label="Tampilkan kata sandi"><i class="fa-regular fa-eye"></i></button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Masuk</button>
        </form>
        <p class="auth-alt">Belum punya akun? <a href="<?= base_url('register') ?>">Daftar sekarang</a></p>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('lihat').addEventListener('click', function () {
    var i = document.getElementById('password'), tampil = i.type === 'password';
    i.type = tampil ? 'text' : 'password';
    this.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    this.innerHTML = '<i class="fa-regular ' + (tampil ? 'fa-eye-slash' : 'fa-eye') + '"></i>';
});
</script>
<?= $this->endSection() ?>
