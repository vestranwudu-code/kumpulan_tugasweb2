<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<?php
include 'koneksi.php';

// 1. Proses TAMBAH data baru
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

// 2. Proses EDIT data barang
if (isset($_POST['update'])) {
    $id          = $_POST['id'];
    $kode_barang = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga       = $_POST['harga'];
    $satuan      = mysqli_real_escape_string($conn, $_POST['satuan']);
    $jumlah_stok = $_POST['jumlah_stok'];

    $query = "UPDATE barang SET 
              kode_barang='$kode_barang', 
              nama_barang='$nama_barang', 
              kategori='$kategori', 
              harga='$harga', 
              satuan='$satuan', 
              jumlah_stok='$jumlah_stok' 
              WHERE id='$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php");
        exit();
    } else {
        $error = "Gagal mengupdate data: " . mysqli_error($conn);
    }
}

// 3. Proses TAMBAH STOK cepat (+1 stok)
if (isset($_GET['tambah_stok'])) {
    $id = intval($_GET['tambah_stok']);
    mysqli_query($conn, "UPDATE barang SET jumlah_stok = jumlah_stok + 1 WHERE id='$id'");
    header("Location: index.php");
    exit();
}

// 4. Proses HAPUS data barang
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM barang WHERE id='$id'");
    header("Location: index.php");
    exit();
}

// Ambil semua data barang
$result = mysqli_query($conn, "SELECT * FROM barang ORDER BY id ASC");
if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}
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

        .alert-error {
            background-color: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            padding: 12px 16px;
            border-radius: 9px;
            margin-bottom: 20px;
            font-size: 14px;
        }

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
            white-space: nowrap;
        }

        td {
            padding: 13px 15px;
            border-bottom: 1px solid #cddff4;
            color: #174577;
            white-space: nowrap;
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
            white-space: normal;
        }

        .aksi-group {
            display: flex;
            gap: 6px;
        }

        .btn-aksi {
            padding: 6px 11px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            border: none;
            cursor: pointer;
            display: inline-block;
            color: white;
            transition: 0.2s;
        }

        .btn-stok {
            background-color: #198754;
        }
        .btn-stok:hover {
            background-color: #146c43;
        }

        .btn-edit {
            background-color: #e09f1f;
        }
        .btn-edit:hover {
            background-color: #c28613;
        }

        .btn-hapus {
            background-color: #dc3545;
        }
        .btn-hapus:hover {
            background-color: #b02a37;
        }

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
            max-height: 90vh;
            overflow-y: auto;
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

    <a href="../../../index.php" class="btn-kembali">
        ← Kembali ke Beranda
    </a>

    <div class="judul">
        <h2>Pertemuan 5 - Data Barang</h2>
        <p>Input, edit, dan kelola data barang dari database.</p>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert-error"><?= $error; ?></div>
    <?php endif; ?>

    <div class="card-box">
        <div class="top-bar">
            <h3>Daftar Data Barang</h3>
            <button class="btn-tambah" onclick="bukaModalTambah()">+ Tambah Barang</button>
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
                        <th>Aksi</th>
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
                                <td>
                                    <div class="aksi-group">
                                        <a href="index.php?tambah_stok=<?= $row['id']; ?>" class="btn-aksi btn-stok" title="Tambah Stok +1">+ Stok</a>
                                        
                                        <button type="button" class="btn-aksi btn-edit" 
                                            onclick="bukaModalEdit(
                                                '<?= $row['id']; ?>',
                                                '<?= htmlspecialchars($row['kode_barang'], ENT_QUOTES); ?>',
                                                '<?= htmlspecialchars($row['nama_barang'], ENT_QUOTES); ?>',
                                                '<?= htmlspecialchars($row['kategori'], ENT_QUOTES); ?>',
                                                '<?= $row['harga']; ?>',
                                                '<?= htmlspecialchars($row['satuan'], ENT_QUOTES); ?>',
                                                '<?= $row['jumlah_stok']; ?>'
                                            )">Edit</button>
                                        
                                        <a href="index.php?hapus=<?= $row['id']; ?>" class="btn-aksi btn-hapus" onclick="return confirm('Yakin ingin menghapus barang <?= htmlspecialchars($row['nama_barang'], ENT_QUOTES); ?>?')">Hapus</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="empty-row">Belum ada data barang. Klik tombol <strong>+ Tambah Barang</strong> untuk mengisi data.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- Modal Form Tambah Barang -->
<div id="modalTambah" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Tambah Data Barang</h3>
            <button class="close-btn" onclick="tutupModal('modalTambah')">×</button>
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

<!-- Modal Form Edit Barang -->
<div id="modalEdit" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Data Barang</h3>
            <button class="close-btn" onclick="tutupModal('modalEdit')">×</button>
        </div>
        <form method="POST" action="">
            <input type="hidden" name="id" id="edit_id">
            <div class="form-group">
                <label>Kode Barang</label>
                <input type="text" name="kode_barang" id="edit_kode" required>
            </div>
            <div class="form-group">
                <label>Nama Barang</label>
                <input type="text" name="nama_barang" id="edit_nama" required>
            </div>
            <div class="form-group">
                <label>Kategori</label>
                <select name="kategori" id="edit_kategori" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Elektronik">Elektronik</option>
                    <option value="Alat Tulis">Alat Tulis</option>
                    <option value="Makanan & Minuman">Makanan & Minuman</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="form-group">
                <label>Harga (Rp)</label>
                <input type="number" name="harga" id="edit_harga" required>
            </div>
            <div class="form-group">
                <label>Satuan</label>
                <select name="satuan" id="edit_satuan" required>
                    <option value="">-- Pilih Satuan --</option>
                    <option value="Pcs">Pcs</option>
                    <option value="Unit">Unit</option>
                    <option value="Box">Box</option>
                    <option value="Kg">Kg</option>
                </select>
            </div>
            <div class="form-group">
                <label>Jumlah Stok</label>
                <input type="number" name="jumlah_stok" id="edit_stok" required>
            </div>
            <button type="submit" name="update" class="btn-submit">Simpan Perubahan</button>
        </form>
    </div>
</div>

<script>
    function bukaModalTambah() {
        document.getElementById('modalTambah').style.display = 'flex';
    }

    function bukaModalEdit(id, kode, nama, kategori, harga, satuan, stok) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_kode').value = kode;
        document.getElementById('edit_nama').value = nama;
        document.getElementById('edit_kategori').value = kategori;
        document.getElementById('edit_harga').value = parseInt(harga);
        document.getElementById('edit_satuan').value = satuan;
        document.getElementById('edit_stok').value = stok;
        document.getElementById('modalEdit').style.display = 'flex';
    }

    function tutupModal(modalId) {
        document.getElementById(modalId).style.display = 'none';
    }

    window.onclick = function(event) {
        let modalTambah = document.getElementById('modalTambah');
        let modalEdit = document.getElementById('modalEdit');
        if (event.target == modalTambah) {
            modalTambah.style.display = 'none';
        }
        if (event.target == modalEdit) {
            modalEdit.style.display = 'none';
        }
    }
</script>

</body>
</html>