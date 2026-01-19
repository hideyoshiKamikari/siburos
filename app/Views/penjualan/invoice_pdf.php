<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice Penjualan Buros</title>
    <style>
    body {
        font-family: sans-serif;
        font-size: 14px;
        position: relative;
        padding: 20px;
    }

    .lunas {
        position: absolute;
        top: 100px;
        right: 50px;
        font-size: 36px;
        color: green;
        border: 2px solid green;
        padding: 10px 20px;
        transform: rotate(-20deg);
        opacity: 0.6;
        z-index: 1000;
    }

    .header {
        margin-bottom: 20px;
    }

    .header h2 {
        margin-bottom: 5px;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    .table,
    .table th,
    .table td {
        border: 1px solid #000;
    }

    .table th,
    .table td {
        padding: 8px;
        text-align: left;
    }
    </style>
</head>

<body>

    <div class="header">
        <h2>Invoice</h2>
        <h2> Buros Telur Asin </h2>
        <br>
        <br>
        <p><strong>No Transaksi:</strong> <?= $penjualan['id']; ?></p>
        <p><strong>Tanggal:</strong> <?= $penjualan['tanggal']; ?></p>
        <p><strong>Pelanggan:</strong> <?= $penjualan['nama_pelanggan']; ?></p>
        <p><strong>Alamat:</strong> <?= $penjualan['alamat']; ?></p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Harga/Butir</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Telur Asin</td>
                <td><?= $penjualan['jumlah_telur']; ?> butir</td>
                <td>Rp <?= number_format($penjualan['total_harga'] / $penjualan['jumlah_telur'], 0, ',', '.'); ?></td>
                <td>Rp <?= number_format($penjualan['total_harga'], 0, ',', '.'); ?></td>
            </tr>
        </tbody>
    </table>

    <p style="margin-top: 30px;"><strong>Total Bayar:</strong> Rp
        <?= number_format($penjualan['total_harga'], 0, ',', '.'); ?></p>
    <p><strong>Status:</strong> <?= ucfirst($penjualan['status']); ?></p>

    <?php if ($penjualan['status'] === 'lunas'): ?>
    <div class="lunas">LUNAS</div>
    <?php endif; ?>

</body>

</html>