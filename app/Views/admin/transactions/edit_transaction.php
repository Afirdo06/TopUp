<?php
$this->setVar('title', 'Edit Transaksi');
$this->setVar('menu', 'transactions');
$metode = [
    'qris' => 'QRIS', 'dana' => 'DANA', 'ovo' => 'OVO', 'gopay' => 'GoPay', 'alfamart' => 'Alfamart',
    'indomaret' => 'Indomaret', 'indomart' => 'Indomart', 'transfer_bank' => 'Transfer Bank',
    'bank_transfer' => 'Transfer Bank (lama)', 'credit_card' => 'Kartu Kredit (lama)', 'bni' => 'BNI', 'bri' => 'BRI', 'bca' => 'BCA',
];
$sekarang = old('payment_method', $transaction['payment_method']);
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Edit transaksi #<?= esc($transaction['id']) ?></h1><p>Dibuat oleh <?= esc($transaction['username']) ?> pada <?= esc($transaction['created_at']) ?>.</p></div>
</div>

<section class="panel">
    <div class="panel-b">
        <form action="<?= site_url('admin/transactions/update/' . $transaction['id']) ?>" method="POST" class="form-grid">
            <?= csrf_field() ?>
            <div class="field">
                <label for="username_game">Username game</label>
                <input type="text" name="username_game" id="username_game" maxlength="100" value="<?= esc(old('username_game', $transaction['username_game'])) ?>" required>
            </div>
            <div class="field">
                <label for="game_user_id">ID game</label>
                <input type="text" name="game_user_id" id="game_user_id" maxlength="50" value="<?= esc(old('game_user_id', $transaction['game_user_id'])) ?>" required>
            </div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" value="<?= esc(old('email', $transaction['email'])) ?>" required>
            </div>
            <div class="field">
                <label for="game_id">Game</label>
                <select name="game_id" id="game_id" required>
                    <?php foreach ($games as $game): ?>
                        <option value="<?= esc($game['id']) ?>" <?= (string) $game['id'] === (string) old('game_id', $transaction['game_id']) ? 'selected' : '' ?>><?= esc($game['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="package_id">Paket</label>
                <select name="package_id" id="package_id" required>
                    <?php foreach ($packages as $package): ?>
                        <option value="<?= esc($package['id']) ?>" data-game="<?= esc($package['game_id']) ?>" <?= (string) $package['id'] === (string) old('package_id', $transaction['package_id']) ? 'selected' : '' ?>><?= esc($package['package_name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="payment_method">Metode pembayaran</label>
                <select name="payment_method" id="payment_method" required>
                    <?php foreach ($metode as $kode => $nama): ?>
                        <option value="<?= esc($kode) ?>" <?= $sekarang === $kode ? 'selected' : '' ?>><?= esc($nama) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Simpan perubahan</button>
                <a href="<?= site_url('admin/transactions') ?>" class="btn btn-ghost">Kembali</a>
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
    function saring(ulang) {
        var ada = false;
        opsi.forEach(function (o) {
            var cocok = o.getAttribute('data-game') === game.value;
            o.hidden = !cocok; o.disabled = !cocok;
            if (cocok && !ada && ulang) { paket.value = o.value; ada = true; }
        });
    }
    game.addEventListener('change', function () { saring(true); });
    saring(false);
})();
</script>
<?= $this->endSection() ?>
