<?php
$this->setVar('title', 'Kelola Paket');
$this->setVar('menu', 'packages');
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Kelola paket</h1><p>Pilih game untuk mengatur nominal dan harganya.</p></div>
</div>

<div class="toolbar">
    <label class="search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="cari" placeholder="Cari game berdasarkan nama..." autocomplete="off"></label>
</div>

<section class="panel">
    <div class="tbl-wrap">
        <table class="tbl" id="tabel">
            <thead><tr><th>ID</th><th>Gambar</th><th>Nama game</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach ($games as $game): ?>
                    <tr>
                        <td class="nowrap"><?= esc($game['id']) ?></td>
                        <td><img class="thumb" src="<?= esc(base_url('uploads/' . $game['image'])) ?>" alt="" loading="lazy"></td>
                        <td class="nama"><?= esc($game['name']) ?></td>
                        <td><a href="/admin/packages/manage_items/<?= esc($game['id']) ?>" class="btn btn-primary btn-xs"><i class="fa-solid fa-boxes-stacked"></i> Kelola paket</a></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($games)): ?><tr class="rowempty"><td colspan="4">Belum ada game.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.getElementById('cari').addEventListener('input', function () {
    var q = this.value.trim().toLowerCase();
    document.querySelectorAll('#tabel tbody tr:not(.rowempty)').forEach(function (r) {
        r.style.display = r.querySelector('.nama').textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
    });
});
</script>
<?= $this->endSection() ?>
