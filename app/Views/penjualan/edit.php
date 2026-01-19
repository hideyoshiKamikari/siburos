<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<h1>Edit Penjualan</h1>

<p><strong>Stok Telur Tersedia: <?= $stok_sisa ?></strong></p>

<?php if(session()->getFlashdata('error')): ?>
<p class="flash-error"><?= session()->getFlashdata('error') ?></p>
<?php endif; ?>

<form action="/penjualan/update/<?= $penjualan['id'] ?>" method="post" class="form-stok-penjualan">
    <?= csrf_field() ?>

    <label for="id_pelanggan">Pelanggan</label><br>
    <select id="id_pelanggan" name="id_pelanggan" required>
        <option value="">-- Pilih Pelanggan --</option>
        <?php foreach($pelanggan as $p): ?>
        <option value="<?= esc($p['id']) ?>" <?= $p['id'] == $penjualan['pelanggan_id'] ? 'selected' : '' ?>>
            <?= esc($p['nama']) ?> (<?= esc($p['tipe']) ?>)
        </option>
        <?php endforeach; ?>
    </select>

    <label for="jumlah_telur">Jumlah Telur (butir)</label><br>
    <input type="number" id="jumlah_telur" name="jumlah_telur" min="1" max="<?= $stok_sisa ?>"
        value="<?= $penjualan['jumlah_telur'] ?>" required>

    <label for="total">Total Harga (Rp)</label><br>
    <input type="number" id="total" name="total" value="<?= $penjualan['total_harga'] ?>" readonly required>

    <label for="status_bayar">Status Bayar</label><br>
    <select id="status_bayar" name="status_bayar" required>
        <option value="belum lunas" <?= $penjualan['status'] === 'belum lunas' ? 'selected' : '' ?>>Belum Lunas</option>
        <option value="lunas" <?= $penjualan['status'] === 'lunas' ? 'selected' : '' ?>>Lunas</option>
    </select>

    <label for="keterangan">Keterangan</label><br>
    <textarea id="keterangan" name="keterangan"><?= esc($penjualan['keterangan']) ?></textarea>

    <button type="submit" class="btn btn-primary">Update Penjualan</button>
</form>

<script>
// Mapping id pelanggan ke tipe
const pelangganTipe = {
    <?php foreach($pelanggan as $p): ?> "<?= esc($p['id']) ?>": "<?= esc($p['tipe']) ?>",
    <?php endforeach; ?>
};

function hitungTotal() {
    const idPelanggan = document.getElementById('id_pelanggan').value;
    const jumlahTelur = parseInt(document.getElementById('jumlah_telur').value) || 0;
    const totalInput = document.getElementById('total');

    let hargaPerButir = 4000;

    if (idPelanggan && jumlahTelur > 0) {
        const tipe = pelangganTipe[idPelanggan] || 'biasa';

        if (tipe === 'partai') {
            hargaPerButir = 3250;
        } else if (tipe === 'reseller' || jumlahTelur >= 10) {
            hargaPerButir = 3500;
        }

        const totalHarga = hargaPerButir * jumlahTelur;
        totalInput.value = totalHarga;
    } else {
        totalInput.value = 0;
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('id_pelanggan').addEventListener('change', hitungTotal);
    document.getElementById('jumlah_telur').addEventListener('input', hitungTotal);
});
</script>

<?= $this->endSection() ?>