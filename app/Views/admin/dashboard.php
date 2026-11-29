<?php
$this->setVar('title', 'Dashboard');
$this->setVar('menu', 'dashboard');

// Jumlah transaksi per game untuk grafik
$jumlah = [];
foreach ($transactions as $t) {
    if ($t['game_id'] !== null) {
        $kunci = (int) $t['game_id'];
        $jumlah[$kunci] = ($jumlah[$kunci] ?? 0) + 1;
    }
}
$gameNames = array_column($games, 'name');
$transactionCounts = array_map(static fn ($g) => (int) ($jumlah[(int) $g['id']] ?? 0), $games);
?>
<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="page-head">
    <div><h1>Dashboard</h1><p>Ringkasan toko top-up kamu.</p></div>
    <div class="actions">
        <a class="btn btn-primary btn-sm" href="/admin/games/add"><i class="fa-solid fa-plus"></i> Tambah game</a>
        <a class="btn btn-ghost btn-sm" href="/admin/transactions/create"><i class="fa-solid fa-receipt"></i> Catat transaksi</a>
    </div>
</div>

<div class="stats">
    <div class="stat s1"><i class="fa-solid fa-gamepad"></i><div><b><?= count($games) ?></b><span>Total game</span></div></div>
    <div class="stat s2"><i class="fa-solid fa-boxes-stacked"></i><div><b><?= count($packages) ?></b><span>Total paket</span></div></div>
    <div class="stat s3"><i class="fa-solid fa-receipt"></i><div><b><?= count($transactions) ?></b><span>Total transaksi</span></div></div>
</div>

<section class="panel">
    <div class="panel-h"><h2><i class="fa-solid fa-chart-column" style="color:var(--accent)"></i> Transaksi per game</h2></div>
    <div class="panel-b"><div class="chart-box"><canvas id="transactionsChart" aria-label="Grafik transaksi per game"></canvas></div></div>
</section>

<section class="panel">
    <div class="panel-h"><h2>Daftar game</h2><a class="btn btn-ghost btn-xs" href="/admin/manage_games">Kelola</a></div>
    <div class="panel-b">
        <?php if (! empty($games)): ?>
            <div class="games" style="padding-bottom:0">
                <?php foreach ($games as $game): ?>
                    <div class="game">
                        <div class="game-cover"><img src="<?= esc(base_url('uploads/' . $game['image'])) ?>" alt="<?= esc($game['name']) ?>" loading="lazy"></div>
                        <h3><?= esc($game['name']) ?></h3>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="hint">Belum ada game.</p>
        <?php endif; ?>
    </div>
</section>

<section class="panel">
    <div class="panel-h"><h2>Daftar paket</h2><a class="btn btn-ghost btn-xs" href="/admin/manage_packages">Kelola</a></div>
    <div class="panel-b">
        <?php if (! empty($packages)): ?>
            <div class="pk-grid">
                <?php foreach ($packages as $package): ?>
                    <div class="pk">
                        <span class="pill"><?= esc($package['game_name']) ?></span>
                        <h3><?= esc($package['package_name']) ?></h3>
                        <div class="pr"><?= $package['currency_type'] === 'USD' ? '$ ' . esc(number_format((float) $package['price'], 2, '.', ',')) : 'Rp ' . esc(number_format((float) $package['price'], 0, ',', '.')) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="hint">Belum ada paket.</p>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
(function () {
    var warna = getComputedStyle(document.documentElement);
    Chart.defaults.color = '#9aa6d4';
    Chart.defaults.font.family = '"Plus Jakarta Sans", system-ui, sans-serif';
    new Chart(document.getElementById('transactionsChart'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($gameNames, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
            datasets: [{
                label: 'Jumlah transaksi',
                data: <?= json_encode($transactionCounts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
                backgroundColor: '#ff8a1f',
                borderRadius: 8,
                maxBarThickness: 46
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#27315c' } },
                x: { grid: { display: false } }
            }
        }
    });
})();
</script>
<?= $this->endSection() ?>
