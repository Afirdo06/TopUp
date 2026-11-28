<?php
$this->setVar('title', 'Paket ' . $game['name']);
$this->setVar('menu', 'packages');
$harga = static function (array $p): string {
    return $p['currency_type'] === 'USD'
        ? '$ ' . number_format((float) $p['price'], 2, '.', ',')
        : 'Rp ' . number_format((float) $p['price'], 0, ',', '.');
};
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Paket <?= esc($game['name']) ?></h1><p><?= count($packages) ?> paket.</p></div>
    <div class="actions">
        <a class="btn btn-primary btn-sm" href="/admin/packages/add/<?= esc($game['id']) ?>"><i class="fa-solid fa-plus"></i> Tambah paket</a>
        <a class="btn btn-ghost btn-sm" href="/admin/manage_packages">Pilih game lain</a>
    </div>
</div>

<?php if (! empty($packages)): ?>
    <div class="pk-grid">
        <?php foreach ($packages as $package): ?>
            <div class="pk">
                <h3><?= esc($package['package_name']) ?></h3>
                <div class="pr"><?= esc($harga($package)) ?></div>
                <div class="act">
                    <a href="/admin/packages/edit/<?= esc($package['id']) ?>" class="btn btn-warn btn-xs"><i class="fa-solid fa-pen"></i> Edit</a>
                    <form action="<?= site_url('/admin/packages/delete/' . $package['id']) ?>" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket ini?');">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-danger btn-xs"><i class="fa-solid fa-trash"></i> Hapus</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <section class="panel"><div class="panel-b">
        <h2 style="margin:0 0 6px;font-size:18px">Belum ada paket</h2>
        <p class="hint" style="margin:0">Tambahkan paket untuk game <?= esc($game['name']) ?>.</p>
    </div></section>
<?php endif; ?>
<?= $this->endSection() ?>
