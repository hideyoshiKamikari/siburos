<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1>Data Stok Telur</h1>

<?php if(session()->getFlashdata('success')): ?>
<p style="color:green;"><?= session()->getFlashdata('success') ?></p>
<?php endif; ?>

<p><strong>Stok Telur Tersedia: <?= $stok_sisa ?> butir</strong></p>

<a href="/stok_telur/create" class="btn btn-primary">Tambah Stok</a>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Tanggal</th>
            <th>Jenis</th>
            <th>Jumlah</th>
            <th>Keterangan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php $no = 1; ?>
        <?php foreach ($stok as $s): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $s['tanggal'] ?></td>
            <td><?= ucfirst($s['jenis']) ?></td>
            <td><?= $s['jumlah'] ?></td>
            <td><?= $s['keterangan'] ?></td>
            <td class="action-links">
                <?php if($s['jenis'] === 'masuk'): ?>
                <a href="/stok_telur/edit/<?= $s['id'] ?>" class="edit">Edit</a>
                <a href="/stok_telur/delete/<?= $s['id'] ?>" class="delete"
                    onclick="return confirm('Yakin hapus?')">Hapus</a>
                <?php else: ?>
                <em>Auto</em>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?= $this->endSection() ?>