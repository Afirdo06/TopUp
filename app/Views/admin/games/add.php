<?php
$this->setVar('title', 'Tambah Game');
$this->setVar('menu', 'games');
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Tambah game</h1><p>Gambar JPG, PNG, atau WEBP, maksimal 2 MB.</p></div>
</div>

<section class="panel">
    <div class="panel-b">
        <form method="POST" action="/admin/games/save" enctype="multipart/form-data" class="form-grid">
            <?= csrf_field() ?>
            <div class="field">
                <label for="name">Nama game</label>
                <input type="text" id="name" name="name" maxlength="100" value="<?= esc(old('name')) ?>" placeholder="Contoh: Mobile Legends" required>
            </div>
            <div class="field">
                <label for="image">Gambar game</label>
                <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp" required>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan game</button>
                <a href="/admin/manage_games" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
