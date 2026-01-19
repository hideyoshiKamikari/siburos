<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h1>Edit Data Stok Masuk</h1>

<form action="/stok_telur/update/<?= $stok['id'] ?>" method="post" class="form-container">
    <?= csrf_field() ?>

    <label for="tanggal">Tanggal</label>
    <input type="date" id="tanggal" name="tanggal" value="<?= esc($stok['tanggal']) ?>" required>

    <!-- Hidden jenis stok masuk -->
    <input type="hidden" name="jenis" value="masuk">

    <label for="jumlah">Jumlah</label>
    <input type="number" id="jumlah" name="jumlah" min="1" value="<?= esc($stok['jumlah']) ?>" required>

    <label for="keterangan">Keterangan</label>
    <textarea id="keterangan" name="keterangan" rows="3"><?= esc($stok['keterangan']) ?></textarea>

    <button type="submit" class="btn btn-primary">Update</button>
</form>

<a href="/stok_telur" class="btn btn-secondary">Kembali ke daftar</a>

<?= $this->endSection() ?>