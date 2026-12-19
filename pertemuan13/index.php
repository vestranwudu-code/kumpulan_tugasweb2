
<?php
include 'koneksi.php';

$query = mysqli_query($koneksi, "SELECT * FROM produk");

if (!$query) {
    die("Query gagal: " . mysqli_error($koneksi));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Laporan Data Barang</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 35px 20px;
    font-family: Arial, sans-serif;
    background: #eef2f7;
    color: #1e293b;
}

.container {
    max-width: 950px;
    margin: auto;
    background: white;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
}

.header {
    background: linear-gradient(135deg, #1e40af, #2563eb);
    color: white;
    padding: 30px;
}

.header h2 {
    margin: 0 0 10px;
    font-size: 25px;
}

.header p {
    margin: 0;
    color: #dbeafe;
    font-size: 14px;
}

.content {
    padding: 25px;
}

.toolbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 22px;
}

.btn {
    display: inline-block;
    padding: 11px 18px;
    border-radius: 7px;
    text-decoration: none;
    border: none;
    font-size: 14px;
    font-weight: bold;
    cursor: pointer;
}

.btn-back {
    background: #64748b;
    color: white;
}

.btn-print {
    background: #2563eb;
    color: white;
}

.btn:hover {
    opacity: 0.85;
}

.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 450px;
}

th {
    background: #1e40af;
    color: white;
    padding: 15px;
    font-size: 14px;
}

td {
    padding: 14px;
    border-bottom: 1px solid #e2e8f0;
    text-align: center;
    font-size: 14px;
}

tbody tr:nth-child(even) {
    background: #f8fafc;
}

tbody tr:hover {
    background: #eff6ff;
}

.footer {
    margin-top: 20px;
    padding-top: 15px;
    border-top: 1px solid #e2e8f0;
    color: #64748b;
    font-size: 12px;
    text-align: center;
}

@media print {
    body {
        background: white;
        padding: 0;
    }

    .container {
        box-shadow: none;
        border-radius: 0;
    }

    .toolbar {
        display: none;
    }

    .header {
        background: #1e40af !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    th {
        background: #1e40af !important;
        color: white !important;
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>LAPORAN DATA BARANG</h2>
        <p>Sistem Informasi Manajemen Stok Barang</p>
    </div>

    <div class="content">

        <div class="toolbar">

            <a href="javascript:history.back()" class="btn btn-back">
                &#8592; Kembali
            </a>

            <button onclick="window.print()" class="btn btn-print">
                &#128424; Cetak Laporan
            </button>

        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Jumlah Barang</th>
                    </tr>
                </thead>

                <tbody>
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
                </tbody>

            </table>
        </div>

        <div class="footer">
            Laporan Data Barang - Sistem Informasi Manajemen Stok
        </div>

    </div>
</div>

</body>
</html>
