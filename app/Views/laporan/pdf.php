<!DOCTYPE html>
<html>

<head>
    <title>Laporan Penjualan</title>
    <style>
    body {
        font-family: Arial, sans-serif;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    th,
    td {
        border: 1px solid #333;
        padding: 8px;
        text-align: left;
    }

    th {
        background-color: #f2f2f2;
    }

    h2,
    h4 {
        margin: 0;
    }
    </style>
</head>

<body>

    <h2>Laporan Penjualan</h2>
    <h4>Periode: <?= date('d-m-Y', strtotime($start)) ?> s/d <?= date('d-m-Y', strtotime($end)) ?></h4>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Jumlah Telur</th>
                <th>Total Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($penjualan)): ?>
            <tr>
                <td colspan="5" style="text-align: center;">Tidak ada data.</td>
            </tr>
            <?php else: ?>
            <?php $no = 1; foreach ($penjualan as $p): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= date('d-m-Y', strtotime($p['tanggal'])) ?></td>
                <td><?= esc($p['nama_pelanggan']) ?></td>
                <td><?= esc($p['jumlah_telur']) ?> butir</td>
                <td>Rp <?= number_format($p['total_harga'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

</body>

</html>