<?php
$this->setVar('title', 'Tambah Paket');
$this->setVar('menu', 'packages');
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Tambah paket</h1><p>Untuk game <?= esc($game['name']) ?>.</p></div>
</div>

<section class="panel">
    <div class="panel-b">
        <form action="/admin/packages/save" method="POST" class="form-grid">
            <?= csrf_field() ?>
            <input type="hidden" name="game_id" value="<?= esc($game['id']) ?>">
            <div class="field">
                <label for="package_name">Nama paket</label>
                <input type="text" id="package_name" name="package_name" minlength="3" maxlength="100" value="<?= esc(old('package_name')) ?>" placeholder="Contoh: 86 Diamond" required>
            </div>
            <div class="field">
                <label for="price">Harga</label>
                <input type="number" id="price" name="price" min="0" step="any" value="<?= esc(old('price')) ?>" placeholder="Contoh: 20000" required>
            </div>
            <div class="field">
                <label for="currency_type">Mata uang</label>
                <select id="currency_type" name="currency_type" required>
                    <option value="IDR" <?= old('currency_type') === 'IDR' ? 'selected' : '' ?>>IDR (Rupiah)</option>
                    <option value="USD" <?= old('currency_type') === 'USD' ? 'selected' : '' ?>>USD (Dolar)</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-ok"><i class="fa-solid fa-floppy-disk"></i> Simpan paket</button>
                <a href="/admin/packages/manage_items/<?= esc($game['id']) ?>" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
