<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1>Edit Pelanggan</h1>

<form method="POST" action="/pelanggan/update/<?= $pelanggan['id'] ?>" class="form-container">
    <label for="nama">Nama:</label>
    <input type="text" name="nama" id="nama" value="<?= esc($pelanggan['nama']) ?>" required>

    <label for="alamat">Alamat:</label>
    <textarea name="alamat" id="alamat" rows="3"><?= esc($pelanggan['alamat']) ?></textarea>

    <label for="kontak">Kontak:</label>
    <input type="text" name="kontak" id="kontak" value="<?= esc($pelanggan['kontak']) ?>" required>

    <label for="tanggal_daftar">Tanggal Daftar:</label>
    <input type="date" name="tanggal_daftar" id="tanggal_daftar" value="<?= esc($pelanggan['tanggal_daftar']) ?>"
        required>

    <label for="tipe">Tipe Pelanggan:</label>
    <select name="tipe" id="tipe" required>
        <option value="biasa" <?= $pelanggan['tipe'] === 'biasa' ? 'selected' : '' ?>>Biasa</option>
        <option value="reseller" <?= $pelanggan['tipe'] === 'reseller' ? 'selected' : '' ?>>Reseller</option>
        <option value="partai" <?= $pelanggan['tipe'] === 'partai' ? 'selected' : '' ?>>Partai</option>
    </select>

    <button type="submit" class="btn btn-primary">Update</button>
</form>

<a href="/pelanggan" class="btn btn-secondary">Kembali ke daftar</a>

<?= $this->endSection() ?>