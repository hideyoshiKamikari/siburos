<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<h2>Laporan Penjualan</h2>

<form method="post" action="/laporan">
    <label for="start_date">Dari Tanggal:</label>
    <input type="date" name="start_date" required>

    <label for="end_date">Sampai Tanggal:</label>
    <input type="date" name="end_date" required>

    <button type="submit" class="btn btn-primary">Tampilkan</button>
</form>

<?php if ($filter): ?>
<h4>Hasil Laporan dari <?= esc($start) ?> sampai <?= esc($end) ?></h4>

<?php if (empty($penjualan)): ?>
<p>Tidak ada data penjualan pada rentang tanggal tersebut.</p>
<?php else: ?>
<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Jumlah Telur</th>
            <th>Total Harga</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($penjualan as $p): ?>
        <tr>
            <td><?= esc($p['tanggal']) ?></td>
            <td><?= esc($p['pelanggan_id']) ?></td>
            <td><?= esc($p['jumlah_telur']) ?> butir</td>
            <td>Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<br>
<form action="/laporan/pdf" method="post" target="_blank">
    <input type="hidden" name="start_date" value="<?= esc($start) ?>">
    <input type="hidden" name="end_date" value="<?= esc($end) ?>">
    <button type="submit" class="btn btn-danger">Export PDF</button>
</form>
<?php endif; ?>
<?php endif; ?>

<?= $this->endSection() ?>