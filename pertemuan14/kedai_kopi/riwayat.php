<?php
include 'cek_akses.php';

$query = "
    SELECT t.*, u.nama_lengkap AS nama_kasir 
    FROM transaksi t
    JOIN users u ON t.user_id = u.id
    ORDER BY t.id DESC
";
$transaksi = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Transaksi - Kedai Kopi Senja</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f8f6f2; color: #333; }
        nav { background: #4a2c2a; padding: 12px; border-radius: 6px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        nav a { color: #fff; text-decoration: none; margin-right: 18px; font-weight: bold; }
        .user-info { color: #f5deb3; font-size: 14px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #6f4e37; color: #fff; }
        .btn { background: #6f4e37; color: #fff; text-decoration: none; padding: 6px 12px; border-radius: 4px; display: inline-block; }
    </style>
</head>
<body>

<nav>
    <div>
        <?php if ($_SESSION['role'] === 'kasir'): ?><a href="index.php">Kasir</a><?php endif; ?>
        <?php if (in_array($_SESSION['role'], ['admin', 'owner'])): ?><a href="menu.php">Daftar Menu</a><?php endif; ?>
        <a href="riwayat.php">Riwayat Transaksi</a>
        <?php if ($_SESSION['role'] === 'owner'): ?><a href="laporan.php">Laporan Keuangan</a><?php endif; ?>
    </div>
    <div class="user-info">
        Halo, <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong> (<?= strtoupper($_SESSION['role']) ?>) |
        <a href="logout.php" style="color:#ff8a80; margin-left:8px;">Logout</a>
    </div>
</nav>

<div class="card">
    <h2>Riwayat Transaksi</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Kasir Bertugas</th>
                <th>Nama Pelanggan</th>
                <th>Total Bayar</th>
                <th>Tanggal Transaksi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($transaksi) > 0): ?>
                <?php $no = 1; while ($row = mysqli_fetch_assoc($transaksi)): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><strong><?= htmlspecialchars($row['kode_transaksi']) ?></strong></td>
                    <td><?= htmlspecialchars($row['nama_kasir']) ?></td>
                    <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                    <td>Rp <?= number_format($row['total_bayar'], 0, ',', '.') ?></td>
                    <td><?= date('d-m-Y H:i', strtotime($row['tanggal_transaksi'])) ?></td>
                    <td>
                        <a href="detail.php?id=<?= $row['id'] ?>" class="btn">Lihat Detail</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px;">Belum ada data transaksi.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>