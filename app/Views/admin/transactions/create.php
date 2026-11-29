<?php
$this->setVar('title', 'Tambah Transaksi');
$this->setVar('menu', 'transactions');
$metode = [
    'qris' => 'QRIS', 'dana' => 'DANA', 'ovo' => 'OVO', 'gopay' => 'GoPay', 'alfamart' => 'Alfamart',
    'indomaret' => 'Indomaret', 'transfer_bank' => 'Transfer Bank', 'bni' => 'BNI', 'bri' => 'BRI', 'bca' => 'BCA',
];
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Tambah transaksi</h1><p>Catat transaksi secara manual. Paket harus milik game yang dipilih.</p></div>
</div>

<section class="panel">
    <div class="panel-b">
        <form action="<?= site_url('/admin/transactions/store') ?>" method="POST" class="form-grid">
            <?= csrf_field() ?>
            <div class="field">
                <label for="game_id">Game</label>
                <select name="game_id" id="game_id" required>
                    <option value="">Pilih game</option>
                    <?php foreach ($games as $game): ?>
                        <option value="<?= esc($game['id']) ?>" <?= (string) old('game_id') === (string) $game['id'] ? 'selected' : '' ?>><?= esc($game['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="package_id">Paket</label>
                <select name="package_id" id="package_id" required>
                    <option value="">Pilih paket</option>
                    <?php foreach ($packages as $package): ?>
                        <option value="<?= esc($package['id']) ?>" data-game="<?= esc($package['game_id']) ?>" <?= (string) old('package_id') === (string) $package['id'] ? 'selected' : '' ?>><?= esc($package['package_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="username_game">Username game</label>
                <input type="text" name="username_game" id="username_game" maxlength="100" value="<?= esc(old('username_game')) ?>" required>
            </div>
            <div class="field">
                <label for="game_user_id">ID game</label>
                <input type="text" name="game_user_id" id="game_user_id" maxlength="50" value="<?= esc(old('game_user_id')) ?>" required>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="<?= esc(old('email')) ?>" required>
            </div>
            <div class="field">
                <label for="payment_method">Metode pembayaran</label>
                <select name="payment_method" id="payment_method" required>
                    <?php foreach ($metode as $kode => $nama): ?>
                        <option value="<?= esc($kode) ?>" <?= old('payment_method') === $kode ? 'selected' : '' ?>><?= esc($nama) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan transaksi</button>
                <a href="/admin/transactions" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
// Tampilkan hanya paket milik game yang dipilih
(function () {
    var game = document.getElementById('game_id'), paket = document.getElementById('package_id');
    var opsi = Array.prototype.slice.call(paket.querySelectorAll('option[data-game]'));
    function saring() {
        opsi.forEach(function (o) {
            var cocok = game.value !== '' && o.getAttribute('data-game') === game.value;
            o.hidden = !cocok; o.disabled = !cocok;
        });
        var terpilih = paket.options[paket.selectedIndex];
        if (terpilih && terpilih.disabled) paket.value = '';
    }
    game.addEventListener('change', saring);
    saring();
})();
</script>
<?= $this->endSection() ?>
