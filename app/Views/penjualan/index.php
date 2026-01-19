<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1>Data Penjualan</h1>

<?php if (session()->getFlashdata('success')) : ?>
<p class="flash-success"><?= session()->getFlashdata('success') ?></p>
<?php elseif (session()->getFlashdata('error')) : ?>
<p class="flash-error"><?= session()->getFlashdata('error') ?></p>
<?php endif; ?>

<a href="/penjualan/create" class="btn btn-primary">+ Tambah Penjualan Baru</a>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Tanggal</th>
            <th>Pelanggan</th>
            <th>Jumlah Telur</th>
            <th>Total Harga</th>
            <th>Status</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($penjualan)) : ?>
        <tr>
            <td colspan="8" style="text-align: center;">Belum ada data penjualan.</td>
        </tr>
        <?php else : ?>
        <?php $no = 1; foreach ($penjualan as $p) : ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= esc($p['tanggal']) ?></td>
            <td><?= esc($p['pelanggan']) ?></td>
            <td><?= esc($p['jumlah_telur']) ?> butir</td>
            <td>Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></td>
            <td>
                <span class="badge <?= $p['status'] === 'lunas' ? 'badge-success' : 'badge-secondary' ?>">
                    <?= ucfirst($p['status']) ?>
                </span>
            </td>
            <td><?= esc($p['keterangan']) ?></td>
            <td class="action-links">
                <a href="/penjualan/edit/<?= $p['id'] ?>" class="edit">Edit</a>
                <a href="/penjualan/delete/<?= $p['id'] ?>" class="delete"
                    onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                <a href="/penjualan/invoicePdf/<?= $p['id'] ?>" target="_blank" class="invoice">Cetak Invoice</a>
            </td>




        </tr>
        <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>


<?= $this->endSection() ?>