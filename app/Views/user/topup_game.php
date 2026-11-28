<?php
/** @var array $game */
/** @var array $packages */
$metode = [
    ['qris',          'QRIS',          'Semua e-wallet dan m-banking', 'qris.png'],
    ['dana',          'DANA',          'Saldo DANA',                   'dana.png'],
    ['ovo',           'OVO',           'Saldo OVO',                    'ovo.png'],
    ['alfamart',      'Alfamart',      'Bayar di kasir',               'alfamart.png'],
    ['indomaret',     'Indomaret',     'Bayar di kasir',               'indomaret.png'],
    ['transfer_bank', 'Transfer Bank', 'Transfer manual',              'transferbaank.jpeg'],
];
$harga = static function (array $p): string {
    return $p['currency_type'] === 'USD'
        ? '$ ' . number_format((float) $p['price'], 2, '.', ',')
        : 'Rp ' . number_format((float) $p['price'], 0, ',', '.');
};
?>
<?= $this->extend('layouts/shop') ?>

<?= $this->section('content') ?>
<div class="wrap">
    <nav class="crumbs" aria-label="Navigasi">
        <a href="<?= base_url('/') ?>">Beranda</a> <i class="fa-solid fa-chevron-right" style="font-size:10px"></i>
        <span><?= esc($game['name']) ?></span>
    </nav>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i><?= esc(session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error"><i class="fa-solid fa-circle-exclamation"></i><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>
    <div class="alert alert-error" id="galat" role="alert" hidden></div>

    <form id="topupForm" action="<?= base_url('user/topup_process') ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="game_id" value="<?= esc($game_id) ?>">

        <div class="layout">
            <aside class="info-card">
                <div class="cover"><img src="<?= esc(base_url('uploads/' . $game['image'])) ?>" alt="<?= esc($game['name']) ?>"></div>
                <div class="info-body">
                    <h1><?= esc($game['name']) ?></h1>
                    <div class="badges">
                        <span class="badge"><i class="fa-solid fa-bolt"></i> Proses cepat</span>
                        <span class="badge b2"><i class="fa-solid fa-shield-halved"></i> Aman</span>
                    </div>
                    <p>Top-up item dan mata uang dalam game dengan cepat dan aman.</p>
                    <p><strong>Cara top-up:</strong> isi data akun, pilih nominal, pilih metode pembayaran, lalu selesaikan pesanan.</p>
                </div>
            </aside>

            <div class="steps">
                <section class="step" id="s1">
                    <div class="step-head"><span class="step-no">1</span><h2>Masukkan data akun</h2><small>Pastikan data benar</small></div>
                    <div class="step-body">
                        <div class="fields">
                            <div class="field">
                                <label for="username_game">Username game</label>
                                <input type="text" id="username_game" name="username_game" maxlength="100" placeholder="Nama di dalam game" required>
                            </div>
                            <div class="field">
                                <label for="game_user_id">ID game</label>
                                <input type="text" id="game_user_id" name="game_user_id" maxlength="50" value="<?= esc($game_user_id) ?>" placeholder="Contoh: 12345678" required>
                            </div>
                        </div>
                        <p class="hint"><i class="fa-regular fa-circle-question"></i> ID game biasanya ada di menu profil di dalam game.</p>
                    </div>
                </section>

                <section class="step" id="s2">
                    <div class="step-head"><span class="step-no">2</span><h2>Pilih nominal</h2><small id="stPaket"></small></div>
                    <div class="step-body">
                        <?php if (empty($packages)): ?>
                            <p class="hint">Belum ada paket untuk game ini.</p>
                        <?php else: ?>
                            <div class="options" role="radiogroup" aria-label="Nominal">
                                <?php foreach ($packages as $p): ?>
                                    <label class="opt" data-nama="<?= esc($p['package_name']) ?>" data-harga="<?= esc($harga($p)) ?>">
                                        <input type="radio" name="package_id" value="<?= esc($p['id']) ?>">
                                        <div class="nm"><?= esc($p['package_name']) ?></div>
                                        <div class="pr"><?= esc($harga($p)) ?></div>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>

                <section class="step" id="s3">
                    <div class="step-head"><span class="step-no">3</span><h2>Pilih metode pembayaran</h2><small id="stBayar"></small></div>
                    <div class="step-body">
                        <div class="options" role="radiogroup" aria-label="Metode pembayaran">
                            <?php foreach ($metode as [$kode, $nama, $ket, $gambar]): ?>
                                <label class="opt" data-nama="<?= esc($nama) ?>">
                                    <input type="radio" name="payment_method" value="<?= esc($kode) ?>">
                                    <div class="pay">
                                        <span class="logo"><img src="<?= esc(base_url('uploads/metodebayar/' . $gambar)) ?>" alt="" loading="lazy"></span>
                                        <div><b><?= esc($nama) ?></b><small><?= esc($ket) ?></small></div>
                                    </div>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </section>

                <section class="step" id="s4">
                    <div class="step-head"><span class="step-no">4</span><h2>Detail kontak</h2><small>Bukti pesanan dikirim ke sini</small></div>
                    <div class="step-body">
                        <div class="field">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" maxlength="150" placeholder="nama@email.com" autocomplete="email" required>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <div class="checkout">
            <div class="wrap checkout-in">
                <div class="sum"><small>Pesanan</small><b id="ringkas">Belum ada nominal dipilih</b></div>
                <div class="total"><small>Total</small><strong id="total">Rp 0</strong></div>
                <button type="submit" class="btn btn-primary" id="beli" disabled><i class="fa-solid fa-bag-shopping"></i> Beli sekarang</button>
            </div>
        </div>
    </form>
</div>

<dialog id="dlgMuat"><div class="dlg"><div class="ic load"><div class="spin"></div></div><h3>Memproses pesanan</h3><p>Mohon tunggu sebentar...</p></div></dialog>
<dialog id="dlgOk">
    <div class="dlg">
        <div class="ic"><i class="fa-solid fa-check"></i></div>
        <h3>Pesanan berhasil dibuat</h3>
        <p>Terima kasih! Berikut ringkasan pesananmu.</p>
        <div class="recap" id="recap"></div>
        <a class="btn btn-primary" href="<?= base_url('/') ?>" style="width:100%">Kembali ke beranda</a>
    </div>
</dialog>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    var form = document.getElementById('topupForm');
    var beli = document.getElementById('beli');
    var galat = document.getElementById('galat');
    var ringkas = document.getElementById('ringkas');
    var total = document.getElementById('total');

    function pilihan(nama) {
        var r = form.querySelector('input[name="' + nama + '"]:checked');
        return r ? r.closest('.opt') : null;
    }
    function tandai(id, ok) { document.getElementById(id).classList.toggle('done', ok); }

    function perbarui() {
        var p = pilihan('package_id'), m = pilihan('payment_method');
        form.querySelectorAll('.opt').forEach(function (o) {
            o.classList.toggle('sel', o.querySelector('input').checked);
        });
        document.getElementById('stPaket').textContent = p ? p.getAttribute('data-nama') : '';
        document.getElementById('stBayar').textContent = m ? m.getAttribute('data-nama') : '';
        total.textContent = p ? p.getAttribute('data-harga') : 'Rp 0';
        ringkas.textContent = p
            ? p.getAttribute('data-nama') + (m ? ' · ' + m.getAttribute('data-nama') : '')
            : 'Belum ada nominal dipilih';

        var akun = form.username_game.value.trim() !== '' && form.game_user_id.value.trim() !== '';
        var email = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email.value.trim());
        tandai('s1', akun); tandai('s2', !!p); tandai('s3', !!m); tandai('s4', email);
        beli.disabled = !(akun && p && m && email);
    }
    form.addEventListener('input', perbarui);
    form.addEventListener('change', perbarui);
    perbarui();

    function tampilGalat(pesan) {
        galat.textContent = pesan;
        galat.hidden = false;
        galat.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        galat.hidden = true;
        if (beli.disabled) return;

        var dlgMuat = document.getElementById('dlgMuat'), dlgOk = document.getElementById('dlgOk');
        var p = pilihan('package_id'), m = pilihan('payment_method');
        var rekap = [
            ['Game', <?= json_encode($game['name'], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>],
            ['Nominal', p.getAttribute('data-nama')],
            ['Pembayaran', m.getAttribute('data-nama')],
            ['ID game', form.game_user_id.value.trim()],
            ['Total', p.getAttribute('data-harga')]
        ];

        beli.disabled = true;
        dlgMuat.showModal();
        fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) {
                return r.json().then(
                    function (d) { return { ok: r.ok, d: d }; },
                    function () { return { ok: false, d: null }; }
                );
            })
            .then(function (h) {
                dlgMuat.close();
                if (h.ok && h.d && h.d.success) {
                    var box = document.getElementById('recap');
                    box.innerHTML = '';
                    rekap.forEach(function (r) {
                        var row = document.createElement('div'), a = document.createElement('span'), b = document.createElement('b');
                        a.textContent = r[0]; b.textContent = r[1];
                        row.appendChild(a); row.appendChild(b); box.appendChild(row);
                    });
                    dlgOk.showModal();
                } else if (h.d && h.d.message) {
                    tampilGalat(h.d.message); perbarui();
                } else {
                    tampilGalat('Sesi sudah berakhir. Muat ulang halaman lalu coba lagi.'); perbarui();
                }
            })
            .catch(function () { dlgMuat.close(); tampilGalat('Tidak dapat terhubung ke server. Coba lagi.'); perbarui(); });
    });
})();
</script>
<?= $this->endSection() ?>
