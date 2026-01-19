<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1>Tambah Pelanggan</h1>

<form method="POST" action="/pelanggan/store" class="form-container">
    <label for="nama">Nama:</label>
    <input type="text" name="nama" id="nama" required>

    <label for="alamat">Alamat:</label>
    <textarea name="alamat" id="alamat" rows="3"></textarea>

    <label for="kontak">Kontak:</label>
    <input type="text" name="kontak" id="kontak" required>

    <label for="tanggal_daftar">Tanggal Daftar:</label>
    <input type="date" name="tanggal_daftar" id="tanggal_daftar" required>

    <label for="tipe">Tipe Pelanggan:</label>
    <select name="tipe" id="tipe" required>
        <option value="biasa">Biasa</option>
        <option value="reseller">Reseller</option>
        <option value="partai">Partai</option>
    </select>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>

<a href="/pelanggan" class="btn btn-secondary">Kembali ke daftar</a>

<?= $this->endSection() ?>