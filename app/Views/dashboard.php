<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<h1>Dashboard</h1>

<div class="dashboard-cards">
    <div class="card">
        <h3>Stok Telur Saat Ini</h3>
        <p><?= number_format($stok_sisa) ?> butir</p>
    </div>

    <div class="card">
        <h3>Penghasilan Bulan Ini</h3>
        <p>Rp <?= number_format($penghasilan_bulan, 0, ',', '.') ?></p>
    </div>
</div>

<hr>

<h3>Grafik Penjualan Harian</h3>
<canvas id="grafikPenjualan" width="400" height="150"></canvas>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('grafikPenjualan').getContext('2d');
const chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: <?= json_encode(array_column($penjualan_harian, 'tanggal')) ?>,
        datasets: [{
            label: 'Jumlah Telur Terjual',
            data: <?= json_encode(array_column($penjualan_harian, 'total_terjual')) ?>,
            borderColor: 'blue',
            fill: false,
            tension: 0.2
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    precision: 0
                }
            }
        }
    }
});
</script>

<style>
.dashboard-cards {
    display: flex;
    gap: 2rem;
    margin-bottom: 2rem;
}

.card {
    border: 1px solid #ccc;
    padding: 1rem;
    flex: 1;
    background-color: #f9f9f9;
}
</style>

<?= $this->endSection() ?>