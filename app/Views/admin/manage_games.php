<?php
$this->setVar('title', 'Kelola Game');
$this->setVar('menu', 'games');
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Kelola game</h1><p><?= count($games) ?> game terdaftar.</p></div>
    <div class="actions"><a class="btn btn-primary btn-sm" href="/admin/games/add"><i class="fa-solid fa-plus"></i> Tambah game</a></div>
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
                        <td>
                            <div class="act">
                                <a href="/admin/games/edit/<?= esc($game['id']) ?>" class="btn btn-warn btn-xs"><i class="fa-solid fa-pen"></i> Edit</a>
                                <form action="/admin/games/delete/<?= esc($game['id']) ?>" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus game ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-danger btn-xs"><i class="fa-solid fa-trash"></i> Hapus</button>
                                </form>
                            </div>
                        </td>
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
