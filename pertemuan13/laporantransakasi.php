
<?php
include 'koneksi.php';

// FILTER TANGGAL
$tanggal_awal = $_GET['tanggal_awal'] ?? '';
$tanggal_akhir = $_GET['tanggal_akhir'] ?? '';

$periode = $_GET['periode'] ?? 'harian';

// Validasi pilihan periode
if (!in_array($periode, ['harian', 'bulanan', 'tahunan'])) {
    $periode = 'harian';
}

// Filter SQL
$filter = "";

if ($tanggal_awal != '' && $tanggal_akhir != '') {
    $awal = mysqli_real_escape_string($koneksi, $tanggal_awal);
    $akhir = mysqli_real_escape_string($koneksi, $tanggal_akhir);

    if ($awal > $akhir) {
        die("Tanggal awal tidak boleh melebihi tanggal akhir.");
    }

    $filter = " WHERE DATE(p.tanggal)
                BETWEEN '$awal' AND '$akhir' ";
}

// FORMAT PERIODE
if ($periode == 'harian') {
    $format = "%Y-%m-%d";
} elseif ($periode == 'bulanan') {
    $format = "%Y-%m";
} else {
    $format = "%Y";
}

// FUNGSI FORMAT RUPIAH
function rupiah($angka) {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// FUNGSI AMAN MENAMPILKAN TEKS
function e($teks) {
    return htmlspecialchars((string)$teks, ENT_QUOTES, 'UTF-8');
}

// 1. LAPORAN REKAPITULASI TRANSAKSI
$query_rekap = mysqli_query($koneksi, "
    SELECT
        p.id_penjualan,
        p.no_invoice,
        p.tanggal,
        p.kasir,
        p.pelanggan,
        p.metode_pembayaran,
        SUM(d.jumlah * pr.harga_satuan) AS total_bayar
    FROM penjualan p
    JOIN detail_penjualan d
        ON p.id_penjualan = d.id_penjualan
    JOIN produk_jual pr
        ON d.id_produk = pr.id_produk
    $filter
    GROUP BY
        p.id_penjualan,
        p.no_invoice,
        p.tanggal,
        p.kasir,
        p.pelanggan,
        p.metode_pembayaran
    ORDER BY p.tanggal DESC
");

// 2. LAPORAN DETAIL TRANSAKSI
$query_detail = mysqli_query($koneksi, "
    SELECT
        p.no_invoice,
        p.tanggal,
        pr.kode_produk,
        pr.nama_produk,
        pr.harga_satuan,
        d.jumlah,
        (d.jumlah * pr.harga_satuan) AS subtotal
    FROM penjualan p
    JOIN detail_penjualan d
        ON p.id_penjualan = d.id_penjualan
    JOIN produk_jual pr
        ON d.id_produk = pr.id_produk
    $filter
    ORDER BY p.tanggal DESC, p.id_penjualan DESC
");

// 3. LAPORAN PERIODIK
$query_periodik = mysqli_query($koneksi, "
    SELECT
        DATE_FORMAT(p.tanggal, '$format') AS waktu,
        COUNT(DISTINCT p.id_penjualan) AS jumlah_transaksi,
        SUM(d.jumlah * pr.harga_satuan) AS omzet
    FROM penjualan p
    JOIN detail_penjualan d
        ON p.id_penjualan = d.id_penjualan
    JOIN produk_jual pr
        ON d.id_produk = pr.id_produk
    $filter
    GROUP BY waktu
    ORDER BY waktu DESC
");

// MENGHITUNG TOTAL TRANSAKSI DAN OMZET
$query_total = mysqli_query($koneksi, "
    SELECT
        COUNT(DISTINCT p.id_penjualan) AS total_transaksi,
        COALESCE(SUM(d.jumlah * pr.harga_satuan), 0) AS total_omzet
    FROM penjualan p
    JOIN detail_penjualan d
        ON p.id_penjualan = d.id_penjualan
    JOIN produk_jual pr
        ON d.id_produk = pr.id_produk
    $filter
");

$total = mysqli_fetch_assoc($query_total);
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Laporan Transaksi</title>

<style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 20px;
        font-family: Arial, sans-serif;
        background: #eaf2fc;
        color: #174577;
    }

    .container {
        max-width: 1200px;
        margin: auto;
    }

    h2 {
        color: #102f55;
        margin-bottom: 20px;
    }

    h3 {
        color: #174577;
        margin-top: 0;
    }

    .panel {
        background: white;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 22px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        overflow-x: auto;
    }

    .filter {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: end;
    }

    .filter div {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    input, select {
        padding: 9px;
        border: 1px solid #bbb;
        border-radius: 5px;
    }

    button, .reset {
        padding: 10px 16px;
        border: none;
        border-radius: 5px;
        background: #174577;
        color: white;
        cursor: pointer;
        text-decoration: none;
        font-size: 13px;
    }

    button:hover, .reset:hover {
        background: #0d2e52;
    }

    .reset {
        background: #777;
    }

    .ringkasan {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-bottom: 22px;
    }

    .card {
        background: #174577;
        color: white;
        padding: 20px;
        border-radius: 8px;
    }

    .card p {
        margin: 0 0 10px;
    }

    .card h3 {
        color: white;
        margin: 0;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 650px;
        font-size: 13px;
    }

    th, td {
        border: 1px solid #ddd;
        padding: 11px;
        text-align: left;
    }

    th {
        background: #174577;
        color: white;
    }

    tr:nth-child(even) {
        background: #f4f7fb;
    }

    .angka {
        text-align: right;
    }

    .kosong {
        text-align: center;
        padding: 20px;
        color: #777;
    }

    @media print {
        body {
            background: white;
            padding: 10px;
            color: black;
        }

        .filter, .tombol-print {
            display: none;
        }

        .panel {
            box-shadow: none;
            border: 1px solid #ddd;
            break-inside: avoid;
        }

        th {
            background: #eee !important;
            color: black;
        }
    }

    @media (max-width: 600px) {
        .ringkasan {
            grid-template-columns: 1fr;
        }
    }
</style>
</head>

<body>

<div class="container">

    <h2>LAPORAN TRANSAKSI PENJUALAN</h2>

    <!-- FILTER TANGGAL -->
    <div class="panel">
        <h3>Filter Laporan</h3>

        <form method="GET" class="filter">

            <div>
                <label>Tanggal Awal</label>
                <input type="date" name="tanggal_awal"
                    value="<?php echo e($tanggal_awal); ?>">
            </div>

            <div>
                <label>Tanggal Akhir</label>
                <input type="date" name="tanggal_akhir"
                    value="<?php echo e($tanggal_akhir); ?>">
            </div>

            <div>
                <label>Periode</label>
                <select name="periode">
                    <option value="harian"
                        <?php if($periode == 'harian') echo 'selected'; ?>>
                        Harian
                    </option>

                    <option value="bulanan"
                        <?php if($periode == 'bulanan') echo 'selected'; ?>>
                        Bulanan
                    </option>

                    <option value="tahunan"
                        <?php if($periode == 'tahunan') echo 'selected'; ?>>
                        Tahunan
                    </option>
                </select>
            </div>

            <button type="submit">Tampilkan</button>

            <a href="laporantransaksi.php" class="reset">Reset</a>

            <button type="button" class="tombol-print"
                onclick="window.print()">Print</button>

        </form>
    </div>

    <!-- RINGKASAN -->
    <div class="ringkasan">

        <div class="card">
            <p>Total Transaksi</p>
            <h3>
                <?php echo number_format($total['total_transaksi']); ?>
            </h3>
        </div>

        <div class="card">
            <p>Total Omzet</p>
            <h3>
                <?php echo rupiah($total['total_omzet']); ?>
            </h3>
        </div>

    </div>

    <!-- 1. REKAPITULASI TRANSAKSI -->
    <div class="panel">

        <h3>1. Laporan Rekapitulasi Transaksi</h3>

        <table>
            <tr>
                <th>No</th>
                <th>Nomor Invoice</th>
                <th>Tanggal</th>
                <th>Kasir</th>
                <th>Pelanggan</th>
                <th>Total Bayar</th>
                <th>Metode Pembayaran</th>
            </tr>

            <?php
            $no = 1;

            if (mysqli_num_rows($query_rekap) > 0) {
                while ($data = mysqli_fetch_assoc($query_rekap)) {
            ?>

            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo e($data['no_invoice']); ?></td>
                <td><?php echo date('d-m-Y H:i', strtotime($data['tanggal'])); ?></td>
                <td><?php echo e($data['kasir']); ?></td>
                <td><?php echo e($data['pelanggan']); ?></td>
                <td class="angka"><?php echo rupiah($data['total_bayar']); ?></td>
                <td><?php echo e($data['metode_pembayaran']); ?></td>
            </tr>

            <?php
                }
            } else {
                echo '<tr><td colspan="7" class="kosong">Belum ada transaksi.</td></tr>';
            }
            ?>
        </table>

    </div>

    <!-- 2. DETAIL TRANSAKSI -->
    <div class="panel">

        <h3>2. Laporan Detail Transaksi</h3>

        <table>
            <tr>
                <th>No</th>
                <th>Nomor Invoice</th>
                <th>Tanggal</th>
                <th>Kode Produk</th>
                <th>Nama Item</th>
                <th class="angka">Harga Satuan</th>
                <th class="angka">Qty</th>
                <th class="angka">Subtotal</th>
            </tr>

            <?php
            $no = 1;

            if (mysqli_num_rows($query_detail) > 0) {
                while ($data = mysqli_fetch_assoc($query_detail)) {
            ?>

            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo e($data['no_invoice']); ?></td>
                <td><?php echo date('d-m-Y', strtotime($data['tanggal'])); ?></td>
                <td><?php echo e($data['kode_produk']); ?></td>
                <td><?php echo e($data['nama_produk']); ?></td>
                <td class="angka"><?php echo rupiah($data['harga_satuan']); ?></td>
                <td class="angka"><?php echo $data['jumlah']; ?></td>
                <td class="angka"><?php echo rupiah($data['subtotal']); ?></td>
            </tr>

            <?php
                }
            } else {
                echo '<tr><td colspan="8" class="kosong">Belum ada detail transaksi.</td></tr>';
            }
            ?>
        </table>

    </div>

    <!-- 3. LAPORAN PERIODIK -->
    <div class="panel">

        <h3>3. Laporan Periodik</h3>

        <p>
            Rekapitulasi omzet berdasarkan periode
            <?php echo ucfirst($periode); ?>.
        </p>

        <table>
            <tr>
                <th>No</th>
                <th>Periode</th>
                <th>Jumlah Transaksi</th>
                <th class="angka">Total Omzet</th>
            </tr>

            <?php
            $no = 1;

            if (mysqli_num_rows($query_periodik) > 0) {
                while ($data = mysqli_fetch_assoc($query_periodik)) {
            ?>

            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo e($data['waktu']); ?></td>
                <td><?php echo $data['jumlah_transaksi']; ?></td>
                <td class="angka"><?php echo rupiah($data['omzet']); ?></td>
            </tr>

            <?php
                }
            } else {
                echo '<tr><td colspan="4" class="kosong">Belum ada data periodik.</td></tr>';
            }
            ?>

        </table>

    </div>

</div>

</body>
</html>
