<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
include 'koneksi.php';

// Proses simpan data ketika form disubmit
if (isset($_POST['simpan'])) {
    $kode_barang = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga       = $_POST['harga'];
    $satuan      = mysqli_real_escape_string($conn, $_POST['satuan']);
    $jumlah_stok = $_POST['jumlah_stok'];

    $query = "INSERT INTO barang (kode_barang, nama_barang, kategori, harga, satuan, jumlah_stok) 
              VALUES ('$kode_barang', '$nama_barang', '$kategori', '$harga', '$satuan', '$jumlah_stok')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Gagal menyimpan data: " . mysqli_error($conn);
    }
}

// Ambil semua data barang
$result = mysqli_query($conn, "SELECT * FROM barang ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertemuan 5 - Data Barang</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #eaf2fc;
            color: #174577;
            font-family: Arial, sans-serif;
        }

        .container {
            width: 92%;
            max-width: 1100px;
            margin: auto;
            padding: 30px 0;
        }

        .btn-kembali {
            display: inline-block;
            background: #1d5089;
            color: white;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 25px;
        }

        .btn-kembali:hover {
            background: #123d6d;
        }

        .judul {
            margin-bottom: 25px;
        }

        .judul h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .judul p {
            color: #52677f;
            font-size: 15px;
        }

        /* Card pembungkus utama seperti di template Pertemuan 4 */
        .card-box {
            background: white;
            border: 1px solid #cddff4;
            border-radius: 17px;
            padding: 24px 22px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .top-bar h3 {
            font-size: 20px;
            color: #174577;
        }

        .btn-tambah {
            background: #1d5089;
            color: white;
            border: none;
            padding: 12px 18px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        .btn-tambah:hover {
            background: #123d6d;
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 10px;
            border: 1px solid #cddff4;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }

        thead {
            background: #1d5089;
            color: white;
        }

        th {
            padding: 14px 15px;
            font-weight: bold;
        }

        td {
            padding: 13px 15px;
            border-bottom: 1px solid #cddff4;
            color: #174577;
        }

        tbody tr:nth-child(even) {
            background-color: #f4f8fe;
        }

        tbody tr:hover {
            background-color: #dceafa;
        }

        .empty-row {
            text-align: center;
            color: #52677f;
            padding: 25px;
        }

        /* Styling Modal Form Input */
        .modal {
            display: none;
            position: fixed;
            z-index: 100;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(23, 69, 119, 0.5);
            justify-content: center;
            align-items: center;
            padding: 15px;
        }

        .modal-content {
            background: white;
            border: 1px solid #cddff4;
            padding: 25px;
            border-radius: 17px;
            width: 100%;
            max-width: 460px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 1px solid #cddff4;
            padding-bottom: 12px;
        }

        .modal-header h3 {
            color: #174577;
            font-size: 20px;
        }

        .close-btn {
            color: #52677f;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
            background: none;
            border: none;
        }

        .close-btn:hover {
            color: #174577;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 6px;
            color: #174577;
        }

        .form-group input, .form-group select {
            width: 100%;
            padding: 11px 12px;
            border-radius: 9px;
            border: 1px solid #cddff4;
            background-color: #f8fbff;
            color: #174577;
            font-size: 14px;
        }

        .form-group input:focus, .form-group select:focus {
            outline: none;
            border-color: #1d5089;
            background-color: white;
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            background: #1d5089;
            color: white;
            border: none;
            border-radius: 9px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            margin-top: 8px;
        }

        .btn-submit:hover {
            background: #123d6d;
        }
    </style>
</head>
<body>

<div class="container">

    <!-- TOMBOL KEMBALI KE HALAMAN UTAMA -->
    <a href="../../../index.php" class="btn-kembali">
        ← Kembali ke Beranda
    </a>

    <div class="judul">
        <h2>Pertemuan 5 - Data Barang</h2>
        <p>Input dan menampilkan data barang dari database.</p>
    </div>

    <div class="card-box">
        <div class="top-bar">
            <h3>Daftar Data Barang</h3>
            <button class="btn-tambah" onclick="bukaModal()">+ Tambah Barang</button>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Satuan</th>
                        <th>Jumlah Stok</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><strong><?= htmlspecialchars($row['kode_barang']); ?></strong></td>
                                <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                                <td><?= htmlspecialchars($row['kategori']); ?></td>
                                <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                                <td><?= htmlspecialchars($row['satuan']); ?></td>
                                <td><?= $row['jumlah_stok']; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="empty-row">Belum ada data barang. Klik tombol <strong>+ Tambah Barang</strong> untuk mengisi data.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Form Tambah Barang -->
<div id="modalForm" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Data Barang</h3>
            <button class="close-btn" onclick="tutupModal()">×</button>
        </div>
        <form method="POST" action="">
            <div class="form-group">
                <label>Kode Barang</label>
                <input type="text" name="kode_barang" placeholder="Contoh: BRG001" required>
            </div>
            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" placeholder="Masukkan nama barang" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Elektronik">Elektronik</option>
                    <option value="Alat Tulis">Alat Tulis</option>
                    <option value="Makanan & Minuman">Makanan & Minuman</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" placeholder="Contoh: 15000" required>
            </div>
            <div class="form-group">
                <label>Satuan</label>
                <select name="satuan" required>
                    <option value="">-- Pilih Satuan --</option>
                    <option value="Pcs">Pcs</option>
                    <option value="Unit">Unit</option>
                    <option value="Box">Box</option>
                    <option value="Kg">Kg</option>
                </select>
            </div>
            <div class="form-group">
                <label>Jumlah Stok</label>
                <input type="number" name="jumlah_stok" placeholder="Contoh: 50" required>
            </div>
            <button type="submit" name="simpan" class="btn-submit">Simpan Barang</button>
        </form>
    </div>
</div>

<script>
    function bukaModal() {
        document.getElementById('modalForm').style.display = 'flex';
    }
    function tutupModal() {
        document.getElementById('modalForm').style.display = 'none';
    }
    window.onclick = function(event) {
        let modal = document.getElementById('modalForm');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
</script>

</body>
</html>