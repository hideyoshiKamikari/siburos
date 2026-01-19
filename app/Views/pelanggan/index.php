<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1>Daftar Pelanggan</h1>

<a href="/pelanggan/create" class="btn">Tambah Pelanggan</a>

<table>
    <thead>
        <tr>
            <th>No.</th>
            <th>Nama</th>
            <th>Alamat</th>
            <th>Kontak</th>
            <th>Tanggal Daftar</th>
            <th>Tipe</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($pelanggan) && is_array($pelanggan)) : ?>
        <?php $no = 1; ?>
        <?php foreach ($pelanggan as $p) : ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= esc($p['nama']) ?></td>
            <td><?= esc($p['alamat']) ?></td>
            <td><?= esc($p['kontak']) ?></td>
            <td><?= esc($p['tanggal_daftar']) ?></td>
            <td>
                <?php
                    $tipeClass = 'badge-primary';
                    if ($p['tipe'] === 'reseller') {
                        $tipeClass = 'badge-success';
                    } elseif ($p['tipe'] === 'partai') {
                        $tipeClass = 'badge-secondary';
                    }
                ?>
                <span class="badge <?= $tipeClass ?>"><?= strtoupper($p['tipe']) ?></span>
            </td>
            <td class="action-links">
                <a href="/pelanggan/edit/<?= $p['id'] ?>" class="edit">Edit</a>
                <a href="/pelanggan/delete/<?= $p['id'] ?>" class="delete"
                    onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php else : ?>
        <tr>
            <td colspan="7" style="text-align:center;">Tidak ada data pelanggan.</td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>

<?= $this->endSection() ?>