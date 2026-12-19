<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$q_trx = mysqli_query($conn, "SELECT * FROM transaksi WHERE id = $id");
$trx = mysqli_fetch_assoc($q_trx);

if (!$trx) {
    die("Data transaksi tidak ditemukan.");
}

$q_detail = mysqli_query($conn, "
    SELECT d.*, p.nama_produk 
    FROM detail_transaksi d 
    JOIN produk p ON d.produk_id = p.id 
    WHERE d.transaksi_id = $id
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nota Transaksi - <?= htmlspecialchars($trx['no_nota']); ?></title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            background-color: #eaf2fc;
            font-family: 'Courier New', Courier, monospace;
            color: #111111;
            padding: 30px 15px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .nota-paper {
            background-color: #ffffff;
            width: 100%;
            max-width: 480px;
            padding: 30px 28px;
            border: 1px solid #cddff4;
            border-radius: 6px;
            box-shadow: 0 4px 15px rgba(23, 69, 119, 0.08);
            font-size: 13px;
            line-height: 1.5;
        }
        .header-toko {
            text-align: center;
            margin-bottom: 10px;
        }
        .header-toko h2 {
            font-size: 15px;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
        }
        .header-toko p {
            font-size: 12px;
            color: #222222;
        }
        .garis {
            border-top: 1px dashed #333333;
            margin: 10px 0;
        }
        .info-nota {
            font-size: 12px;
        }
        .item-list {
            margin: 10px 0;
        }
        .item-row {
            margin-bottom: 8px;
        }
        .item-nama {
            font-size: 13px;
        }
        .item-detail {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 13px;
            padding: 2px 0;
        }
        .footer-nota {
            text-align: center;
            margin-top: 14px;
            font-size: 12px;
            line-height: 1.6;
        }

        /* Tombol navigasi (hanya tampil di layar, hilang saat diprint) */
        .action-bar {
            margin-top: 20px;
            display: flex;
            gap: 10px;
            font-family: Arial, sans-serif;
        }
        .btn {
            padding: 10px 18px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: bold;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: 0.2s;
        }
        .btn-print {
            background-color: #1d5089;
            color: #ffffff;
        }
        .btn-print:hover {
            background-color: #123d6d;
        }
        .btn-kembali {
            background-color: #ffffff;
            color: #174577;
            border: 1px solid #cddff4;
        }
        .btn-kembali:hover {
            background-color: #dceafa;
        }

        /* Pengaturan khusus saat dicetak / Print Preview */
        @media print {
            body {
                background-color: #ffffff;
                padding: 0;
            }
            .nota-paper {
                box-shadow: none;
                border: none;
                max-width: 100%;
                width: 100%;
                padding: 15px 20px;
            }
            .action-bar {
                display: none !important;
            }
        }
    </style>
</head>
<body onload="window.print()">

<div class="nota-paper">
    <div class="header-toko">
        <h1>TOKO VSTRANS</h>
        <p>Jl.RAYA PANONGAN No.45,KABUAPATEN TANGERANG</p>
        <p>Telp: 0856-9440-3460</p>
    </div>

    <div class="garis"></div>

    <div class="info-nota">
        <div>No. Nota: <?= htmlspecialchars($trx['no_nota']); ?></div>
        <div>Tanggal: <?= date('d-m-Y H:i', strtotime($trx['tanggal'])); ?></div>
    </div>

    <div class="garis"></div>

    <div class="item-list">
        <?php while ($item = mysqli_fetch_assoc($q_detail)): ?>
            <div class="item-row">
                <div class="item-nama"><?= htmlspecialchars($item['nama_produk']); ?></div>
                <div class="item-detail">
                    <span><?= $item['jumlah']; ?> x Rp <?= number_format($item['harga_satuan'], 0, ',', '.'); ?></span>
                    <span>Rp <?= number_format($item['subtotal'], 0, ',', '.'); ?></span>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="garis"></div>

    <div class="total-row">
        <span>TOTAL BELANJA</span>
        <span>Rp <?= number_format($trx['total_bayar'], 0, ',', '.'); ?></span>
    </div>

    <div class="garis"></div>

    <div class="footer-nota">
        <div>Maju Bersama UMKM</div>
        <div>-- Terima Kasih --</div>
        <div>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</div>
    </div>
</div>

<div class="action-bar">
    <button type="button" onclick="window.print()" class="btn btn-print">Cetak Ulang Nota</button>
    <a href="index.php" class="btn btn-kembali">← Transaksi Baru</a>
</div>

</body>
</html>