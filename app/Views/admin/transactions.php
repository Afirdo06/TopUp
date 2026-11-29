<?php
$this->setVar('title', 'Transaksi');
$this->setVar('menu', 'transactions');
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Transaksi</h1><p><?= count($transactions) ?> transaksi tercatat.</p></div>
    <div class="actions"><a class="btn btn-primary btn-sm" href="/admin/transactions/create"><i class="fa-solid fa-plus"></i> Tambah transaksi</a></div>
</div>

<div class="toolbar">
    <label class="search"><i class="fa-solid fa-magnifying-glass"></i><input type="search" id="cari" placeholder="Cari pengguna, game, atau email..." autocomplete="off"></label>
</div>

<section class="panel">
    <div class="tbl-wrap">
        <table class="tbl" id="tabel">
            <thead>
                <tr><th>#</th><th>Pengguna</th><th>Username game</th><th>ID game</th><th>Email</th><th>Game</th><th>Paket</th><th>Pembayaran</th><th>Tanggal</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php foreach ($transactions as $transaction): ?>
                    <tr>
                        <td class="nowrap"><?= esc($transaction['id']) ?></td>
                        <td><?= esc($transaction['username']) ?></td>
                        <td><?= esc($transaction['username_game']) ?></td>
                        <td class="nowrap"><?= esc($transaction['game_user_id']) ?></td>
                        <td><?= esc($transaction['email']) ?></td>
                        <td><?= esc($transaction['game_name']) ?></td>
                        <td><?= esc($transaction['package_name']) ?></td>
                        <td><span class="pill"><?= esc(ucfirst(str_replace('_', ' ', $transaction['payment_method']))) ?></span></td>
                        <td class="nowrap"><?= esc($transaction['created_at']) ?></td>
                        <td>
                            <div class="act">
                                <a href="<?= site_url('admin/transactions/edit/' . $transaction['id']) ?>" class="btn btn-warn btn-xs"><i class="fa-solid fa-pen"></i> Edit</a>
                                <form action="<?= site_url('admin/transactions/delete/' . $transaction['id']) ?>" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus transaksi ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-danger btn-xs"><i class="fa-solid fa-trash"></i> Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($transactions)): ?><tr class="rowempty"><td colspan="10">Belum ada transaksi.</td></tr><?php endif; ?>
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
        r.style.display = r.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
    });
});
</script>
<?= $this->endSection() ?>
