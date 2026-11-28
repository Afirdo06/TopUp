<?php $this->setVar('title', 'Daftar') ?>
<?= $this->extend('layouts/shop') ?>

<?= $this->section('content') ?>
<div class="wrap auth">
    <div class="auth-card">
        <a class="brand" href="<?= base_url('/') ?>"><span class="brand-mark"><i class="fa-solid fa-bolt"></i></span><span>Top<em>Up</em></span></a>
        <h1>Buat akun baru</h1>
        <p class="sub">Gratis dan hanya butuh satu menit.</p>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-error" role="alert"><i class="fa-solid fa-circle-exclamation"></i><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <form action="<?= base_url('register_process') ?>" method="post">
            <?= csrf_field() ?>
            <div class="field">
                <label for="name">Nama lengkap</label>
                <input type="text" id="name" name="name" value="<?= esc(old('name')) ?>" maxlength="100" placeholder="Nama lengkapmu" autocomplete="name" required autofocus>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= esc(old('email')) ?>" maxlength="150" placeholder="nama@email.com" autocomplete="email" required>
            </div>
            <div class="field">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= esc(old('username')) ?>" minlength="4" maxlength="50" placeholder="Minimal 4 karakter" autocomplete="username" required>
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <input type="password" id="password" name="password" minlength="8" maxlength="72" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
            </div>
            <div class="field">
                <label for="confirm_password">Ulangi kata sandi</label>
                <input type="password" id="confirm_password" name="confirm_password" minlength="8" maxlength="72" placeholder="Ketik ulang kata sandi" autocomplete="new-password" required>
            </div>
            <button type="submit" class="btn btn-primary">Daftar</button>
        </form>
        <p class="auth-alt">Sudah punya akun? <a href="<?= base_url('login') ?>">Masuk</a></p>
    </div>
</div>
<?= $this->endSection() ?>
