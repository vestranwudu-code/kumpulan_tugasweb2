<?php
include 'cek_akses.php';

$id = (int)($_GET['id'] ?? 0);
$q_trx = mysqli_query($conn, "
    SELECT t.*, u.nama_lengkap AS nama_kasir 
    FROM transaksi t 
    JOIN users u ON t.user_id = u.id 
    WHERE t.id = $id
");
$trx = mysqli_fetch_assoc($q_trx);

if (!$trx) {
    die("Data transaksi tidak ditemukan. <a href='riwayat.php'>Kembali</a>");
}

$q_detail = mysqli_query($conn, "
    SELECT d.*, m.nama_menu 
    FROM detail_transaksis d
    JOIN menus m ON d.menu_id = m.id
    WHERE d.transaksi_id = $id
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Nota <?= htmlspecialchars($trx['kode_transaksi']) ?></title>
    <style>
        body { font-family: 'Courier New', monospace; background: #f8f6f2; padding: 20px; }
        .struk { max-width: 420px; margin: auto; background: #fff; padding: 20px; border: 1px dashed #333; box-sizing: border-box; }
        h2, p.center { text-align: center; margin: 4px 0; }
        hr { border: none; border-top: 1px dashed #333; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        td { padding: 4px 0; }
        .right { text-align: right; }
        .aksi { max-width: 420px; margin: 15px auto; display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; }
        .btn { background: #6f4e37; color: #fff; border: none; padding: 10px 14px; cursor: pointer; text-decoration: none; font-family: Arial, sans-serif; font-size: 14px; border-radius: 4px; display: inline-block; }
        .sukses { max-width: 420px; margin: 0 auto 12px auto; padding: 10px; background: #d4edda; color: #155724; font-family: Arial, sans-serif; border-radius: 4px; text-align: center; box-sizing: border-box; }
        @media print {
            body { background: #fff; padding: 0; }
            .struk { border: none; width: 100%; max-width: 100%; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>

<?php if (isset($_GET['sukses'])): ?>
    <div class="sukses no-print">Transaksi berhasil disimpan!</div>
<?php endif; ?>

<div class="struk">
    <h2>KEDAI KOPI SENJA</h2>
    <p class="center">Struk Pembayaran</p>
    <hr>
    <p>No Nota   : <?= htmlspecialchars($trx['kode_transaksi']) ?></p>
    <p>Tanggal   : <?= date('d/m/Y H:i', strtotime($trx['tanggal_transaksi'])) ?></p>
    <p>Kasir     : <?= htmlspecialchars($trx['nama_kasir']) ?></p>
    <p>Pelanggan : <?= htmlspecialchars($trx['nama_pelanggan']) ?></p>
    <hr>

    <table>
        <?php while ($item = mysqli_fetch_assoc($q_detail)): ?>
        <tr>
            <td colspan="2"><strong><?= htmlspecialchars($item['nama_menu']) ?></strong></td>
        </tr>
        <tr>
            <td><?= $item['jumlah'] ?> x Rp <?= number_format($item['harga_satuan'], 0, ',', '.') ?></td>
            <td class="right">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <hr>
    <table>
        <tr>
            <td><strong>TOTAL BAYAR</strong></td>
            <td class="right"><strong>Rp <?= number_format($trx['total_bayar'], 0, ',', '.') ?></strong></td>
        </tr>
    </table>
    <hr>
    <p class="center">Terima kasih atas kunjungan Anda!</p>
</div>

<div class="aksi no-print">
    <button onclick="window.print()" class="btn">Cetak Struk</button>
    <a href="riwayat.php" class="btn" style="background:#555;">Kembali ke Riwayat</a>
    <?php if ($_SESSION['role'] === 'kasir'): ?>
        <a href="index.php" class="btn" style="background:#2e7d32;">Transaksi Baru</a>
    <?php endif; ?>
</div>

</body>
</html>