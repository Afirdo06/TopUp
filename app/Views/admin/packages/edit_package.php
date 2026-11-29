<?php
$this->setVar('title', 'Edit Paket');
$this->setVar('menu', 'packages');
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Edit paket</h1><p>Ubah nama, harga, atau mata uang paket.</p></div>
</div>

<section class="panel">
    <div class="panel-b">
        <form action="<?= site_url('/admin/updatePackage/' . $package['id']) ?>" method="POST" class="form-grid">
            <?= csrf_field() ?>
            <div class="field">
                <label for="package_name">Nama paket</label>
                <input type="text" id="package_name" name="package_name" minlength="3" maxlength="100" value="<?= esc(old('package_name', $package['package_name'])) ?>" required>
            </div>
            <div class="field">
                <label for="price">Harga</label>
                <input type="number" id="price" name="price" min="0" step="any" value="<?= esc(old('price', $package['price'])) ?>" required>
            </div>
            <div class="field">
                <label for="currency_type">Mata uang</label>
                <select id="currency_type" name="currency_type" required>
                    <option value="IDR" <?= old('currency_type', $package['currency_type']) === 'IDR' ? 'selected' : '' ?>>IDR (Rupiah)</option>
                    <option value="USD" <?= old('currency_type', $package['currency_type']) === 'USD' ? 'selected' : '' ?>>USD (Dolar)</option>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-ok"><i class="fa-solid fa-floppy-disk"></i> Simpan perubahan</button>
                <a href="/admin/packages/manage_items/<?= esc($game_id) ?>" class="btn btn-ghost">Kembali</a>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
