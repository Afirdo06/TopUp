<?= $this->extend('layouts/shop') ?>

<?= $this->section('content') ?>
<div class="wrap">
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-error flash"><i class="fa-solid fa-circle-exclamation"></i><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <section class="hero" aria-label="Banner">
        <div class="hero-card">
            <h1>Top-up game, <em>cepat</em> dan aman</h1>
            <p>Pilih game favoritmu, tentukan nominal, bayar, dan item langsung diproses. Tanpa ribet, tanpa antre.</p>
            <a class="btn btn-primary" href="#daftar-game"><i class="fa-solid fa-gamepad"></i> Mulai top-up</a>
        </div>
    </section>

    <section class="perks" aria-label="Keunggulan">
        <div class="perk"><i class="fa-solid fa-bolt"></i><div><b>Proses cepat</b><span>Pesanan langsung dicatat</span></div></div>
        <div class="perk"><i class="fa-solid fa-shield-halved"></i><div><b>Aman</b><span>Data akunmu terlindungi</span></div></div>
        <div class="perk"><i class="fa-solid fa-wallet"></i><div><b>Banyak metode bayar</b><span>QRIS, e-wallet, minimarket, bank</span></div></div>
    </section>

    <div class="section-title" id="daftar-game">
        <h2><i class="fa-solid fa-fire"></i> Pilih game</h2>
        <small><span id="jumlah"><?= count($games) ?></span> game</small>
    </div>

    <div class="games" id="daftarGame">
        <?php foreach ($games as $game): ?>
            <a class="game" href="<?= base_url('user/topup_game/' . $game['id']) ?>" data-nama="<?= esc(mb_strtolower($game['name'])) ?>">
                <div class="game-cover">
                    <img src="<?= esc(base_url('uploads/' . $game['image'])) ?>" alt="<?= esc($game['name']) ?>" loading="lazy">
                    <span class="tag"><i class="fa-solid fa-bolt"></i> Instan</span>
                </div>
                <h3><?= esc($game['name']) ?></h3>
            </a>
        <?php endforeach; ?>
    </div>
    <p class="empty" id="kosong"><i class="fa-regular fa-face-frown"></i> Game yang kamu cari tidak ditemukan.</p>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(function () {
    var cari = document.getElementById('cariGame');
    if (!cari) return;
    var kartu = Array.prototype.slice.call(document.querySelectorAll('#daftarGame .game'));
    var kosong = document.getElementById('kosong'), jumlah = document.getElementById('jumlah');
    cari.addEventListener('input', function () {
        var q = cari.value.trim().toLowerCase(), n = 0;
        kartu.forEach(function (k) {
            var cocok = k.getAttribute('data-nama').indexOf(q) !== -1;
            k.style.display = cocok ? '' : 'none';
            if (cocok) n++;
        });
        jumlah.textContent = n;
        kosong.classList.toggle('show', n === 0);
    });
})();
</script>
<?= $this->endSection() ?>
