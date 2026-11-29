<?php
$this->setVar('title', 'Edit Game');
$this->setVar('menu', 'games');
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Edit game</h1><p>Kosongkan gambar jika tidak ingin menggantinya.</p></div>
</div>

<section class="panel">
    <div class="panel-b">
        <form method="POST" action="/admin/games/update/<?= esc($game['id']) ?>" enctype="multipart/form-data" class="form-grid">
            <?= csrf_field() ?>
            <div class="field">
                <label for="name">Nama game</label>
                <input type="text" id="name" name="name" maxlength="100" value="<?= esc(old('name', $game['name'])) ?>" required>
            </div>
            <div class="field">
                <label for="image">Gambar game</label>
                <input type="file" id="image" name="image" accept="image/png,image/jpeg,image/webp">
                <img class="preview" src="<?= esc(base_url('uploads/' . $game['image'])) ?>" alt="Gambar saat ini: <?= esc($game['name']) ?>">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan perubahan</button>
                <a href="/admin/manage_games" class="btn btn-ghost">Kembali</a>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
