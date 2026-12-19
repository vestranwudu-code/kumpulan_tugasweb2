<?php
include 'cek_akses.php';
batasiRole(['owner']);

$tgl_awal  = $_GET['tgl_awal'] ?? date('Y-m-01');
$tgl_akhir = $_GET['tgl_akhir'] ?? date('Y-m-d');

$q_summary = mysqli_query($conn, "
    SELECT COUNT(*) AS jumlah_transaksi, COALESCE(SUM(total_bayar), 0) AS total_pendapatan
    FROM transaksi
    WHERE DATE(tanggal_transaksi) BETWEEN '$tgl_awal' AND '$tgl_akhir'
");
$summary = mysqli_fetch_assoc($q_summary);

$q_produk = mysqli_query($conn, "
    SELECT m.nama_menu, m.kategori, SUM(d.jumlah) AS total_terjual, SUM(d.subtotal) AS total_omzet
    FROM detail_transaksis d
    JOIN transaksi t ON d.transaksi_id = t.id
    JOIN menus m ON d.menu_id = m.id
    WHERE DATE(t.tanggal_transaksi) BETWEEN '$tgl_awal' AND '$tgl_akhir'
    GROUP BY d.menu_id
    ORDER BY total_terjual DESC
");

$q_kasir = mysqli_query($conn, "
    SELECT u.nama_lengkap, COUNT(t.id) AS total_nota, SUM(t.total_bayar) AS total_setoran
    FROM transaksi t
    JOIN users u ON t.user_id = u.id
    WHERE DATE(t.tanggal_transaksi) BETWEEN '$tgl_awal' AND '$tgl_akhir'
    GROUP BY t.user_id
    ORDER BY total_setoran DESC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan - Kedai Kopi Senja</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f8f6f2; color: #333; }
        nav { background: #4a2c2a; padding: 12px; border-radius: 6px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        nav a { color: #fff; text-decoration: none; margin-right: 18px; font-weight: bold; }
        .user-info { color: #f5deb3; font-size: 14px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .summary-grid { display: flex; gap: 20px; margin: 15px 0; }
        .box { flex: 1; background: #efeae4; padding: 15px; border-radius: 6px; border-left: 5px solid #6f4e37; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #6f4e37; color: #fff; }
        input, button { padding: 7px; }
        .btn { background: #6f4e37; color: #fff; border: none; cursor: pointer; border-radius: 4px; }
        @media print {
            nav, form, .no-print { display: none; }
        }
    </style>
</head>
<body>

<nav>
    <div>
        <a href="menu.php">Daftar Menu</a>
        <a href="riwayat.php">Riwayat Transaksi</a>
        <a href="laporan.php">Laporan Keuangan</a>
    </div>
    <div class="user-info">
        Owner: <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong> |
        <a href="logout.php" style="color:#ff8a80; margin-left:8px;">Logout</a>
    </div>
</nav>

<div class="card">
    <h2>Laporan Keuangan & Omzet Penjualan</h2>

    <form method="GET" style="margin-bottom: 15px;">
        Dari Tanggal: <input type="date" name="tgl_awal" value="<?= $tgl_awal ?>" required>
        Sampai Tanggal: <input type="date" name="tgl_akhir" value="<?= $tgl_akhir ?>" required>
        <button type="submit" class="btn">Tampilkan</button>
        <button type="button" class="btn no-print" onclick="window.print()" style="background:#2e7d32;">Cetak Laporan</button>
    </form>

    <div class="summary-grid">
        <div class="box">
            <div>Jumlah Transaksi</div>
            <h3><?= $summary['jumlah_transaksi'] ?> Nota</h3>
        </div>
        <div class="box">
            <div>Total Omzet Pendapatan</div>
            <h3>Rp <?= number_format($summary['total_pendapatan'], 0, ',', '.') ?></h3>
        </div>
    </div>

    <h3>Rekap Penjualan Per Kasir</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Kasir</th>
            <th>Jumlah Nota Diproses</th>
            <th>Total Uang Masuk</th>
        </tr>
        <?php if (mysqli_num_rows($q_kasir) > 0): ?>
            <?php $no = 1; while ($k = mysqli_fetch_assoc($q_kasir)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($k['nama_lengkap']) ?></td>
                <td><?= $k['total_nota'] ?> transaksi</td>
                <td>Rp <?= number_format($k['total_setoran'], 0, ',', '.') ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="4" style="text-align:center;">Tidak ada data.</td></tr>
        <?php endif; ?>
    </table>

    <h3>Rekap Penjualan Per Menu</h3>
    <table>
        <tr>
            <th>No</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Jumlah Terjual</th>
            <th>Total Pendapatan</th>
        </tr>
        <?php if (mysqli_num_rows($q_produk) > 0): ?>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($q_produk)): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($row['nama_menu']) ?></td>
                <td><?= $row['kategori'] ?></td>
                <td><?= $row['total_terjual'] ?></td>
                <td>Rp <?= number_format($row['total_omzet'], 0, ',', '.') ?></td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="5" style="text-align:center;">Tidak ada penjualan pada rentang tanggal ini.</td></tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>