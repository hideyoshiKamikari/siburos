<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1>Tambah Data Stok Masuk</h1>

<form action="/stok_telur/store" method="post" class="form-container">
    <?= csrf_field() ?>

    <label for="tanggal">Tanggal</label>
    <input type="date" id="tanggal" name="tanggal" value="<?= date('Y-m-d') ?>" required>

    <!-- Hidden jenis masuk -->
    <input type="hidden" name="jenis" value="masuk">

    <label for="jumlah">Jumlah</label>
    <input type="number" id="jumlah" name="jumlah" min="1" required>

    <label for="keterangan">Keterangan</label>
    <textarea id="keterangan" name="keterangan" rows="3"></textarea>

    <button type="submit" class="btn btn-primary">Simpan</button>
</form>

<a href="/stok_telur" class="btn btn-secondary">Kembali ke daftar</a>

<?= $this->endSection() ?>