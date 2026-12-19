<?php
include 'koneksi.php';

// Mengambil data produk
$query = mysqli_query($koneksi, "SELECT * FROM produk");

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cetak Laporan Barang</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2 {
            margin-bottom: 5px;
        }

        .tanggal {
            text-align: right;
            margin-bottom: 15px;
            font-size: 13px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #555;
            padding: 10px;
            text-align: center;
            font-size: 14px;
        }

        th {
            background: #e2e8f0;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
        }

        .btn {
            background: #2563eb;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        @media print {
            .btn {
                display: none;
            }

            body {
                margin: 15px;
            }
        }
    </style>
</head>

<body>

    <button class="btn" onclick="window.print()">
        Cetak Laporan
    </button>

    <div class="header">
        <h2>LAPORAN DATA BARANG</h2>
        <p>Daftar Stok Produk</p>
    </div>

    <div class="tanggal">
        Tanggal Cetak: <?= date('d-m-Y'); ?>
    </div>

    <table>
        <tr>
            <th>No</th>
            <th>Nama Barang</th>
            <th>Jumlah Barang</th>
        </tr>

        <?php
        $no = 1;

        if (mysqli_num_rows($query) > 0) {
            while ($data = mysqli_fetch_assoc($query)) {
        ?>

        <tr>
            <td><?= $no++; ?></td>
            <td><?= htmlspecialchars($data['nama_produk']); ?></td>
            <td><?= htmlspecialchars($data['stok']); ?></td>
        </tr>

        <?php
            }
        } else {
        ?>

        <tr>
            <td colspan="3">Belum ada data barang.</td>
        </tr>

        <?php } ?>

    </table>

    <div class="footer">
        <p>Dicetak pada <?= date('d-m-Y H:i'); ?></p>
    </div>

</body>
</html>