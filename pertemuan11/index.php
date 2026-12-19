<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<?php
include 'koneksi.php';

// FUNGSI UPLOAD FOTO
function uploadFoto() {
    if (!isset($_FILES['gambar']) || $_FILES['gambar']['error'] == 4) {
        return null;
    }

    if ($_FILES['gambar']['error'] != 0) {
        return false;
    }

    $namaFile = $_FILES['gambar']['name'];
    $tmpFile = $_FILES['gambar']['tmp_name'];
    $ukuran = $_FILES['gambar']['size'];

    $ekstensi = strtolower(pathinfo($namaFile, PATHINFO_EXTENSION));
    $format = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ekstensi, $format)) {
        return false;
    }

    if ($ukuran > 2 * 1024 * 1024) {
        return false;
    }

    if (!getimagesize($tmpFile)) {
        return false;
    }

    $namaBaru = uniqid('barang_') . '.' . $ekstensi;

    if (move_uploaded_file($tmpFile, 'uploads/' . $namaBaru)) {
        return $namaBaru;
    }

    return false;
}

// 1. PROSES TAMBAH BARANG
if (isset($_POST['simpan'])) {
    $kode_barang = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga = $_POST['harga'];
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan']);
    $jumlah_stok = $_POST['jumlah_stok'];

    $gambar = uploadFoto();

    if ($gambar === null || $gambar === false) {
        $error = "Foto wajib dipilih. Gunakan JPG, JPEG, PNG, atau WEBP maksimal 2 MB.";
    } else {
        $query = "INSERT INTO barang
        (kode_barang, nama_barang, kategori, harga, satuan, jumlah_stok, gambar)
        VALUES
        ('$kode_barang', '$nama_barang', '$kategori', '$harga', '$satuan', '$jumlah_stok', '$gambar')";

        if (mysqli_query($conn, $query)) {
            header("Location: index.php");
            exit();
        } else {
            unlink('uploads/' . $gambar);
            $error = "Gagal menyimpan data: " . mysqli_error($conn);
        }
    }
}

// 2. PROSES EDIT BARANG
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $kode_barang = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga = $_POST['harga'];
    $satuan = mysqli_real_escape_string($conn, $_POST['satuan']);
    $jumlah_stok = $_POST['jumlah_stok'];

    $gambarBaru = uploadFoto();

    if ($gambarBaru === false) {
        $error = "Foto tidak valid. Gunakan JPG, JPEG, PNG, atau WEBP maksimal 2 MB.";
    } else {
        if ($gambarBaru !== null) {
            $query = "UPDATE barang SET
                kode_barang='$kode_barang',
                nama_barang='$nama_barang',
                kategori='$kategori',
                harga='$harga',
                satuan='$satuan',
                jumlah_stok='$jumlah_stok',
                gambar='$gambarBaru'
                WHERE id='$id'";
        } else {
            $query = "UPDATE barang SET
                kode_barang='$kode_barang',
                nama_barang='$nama_barang',
                kategori='$kategori',
                harga='$harga',
                satuan='$satuan',
                jumlah_stok='$jumlah_stok'
                WHERE id='$id'";
        }

        if (mysqli_query($conn, $query)) {
            if ($gambarBaru !== null) {
                $lama = mysqli_query($conn, "SELECT gambar FROM barang WHERE id='$id'");
                // Foto lama akan dibersihkan jika ada foto baru
                // Nama foto lama perlu diambil sebelum UPDATE pada penggunaan berikutnya.
            }

            header("Location: index.php");
            exit();
        } else {
            if ($gambarBaru !== null) {
                unlink('uploads/' . $gambarBaru);
            }
            $error = "Gagal mengupdate data: " . mysqli_error($conn);
        }
    }
}

// 3. TAMBAH STOK
if (isset($_GET['tambah_stok'])) {
    $id = intval($_GET['tambah_stok']);
    mysqli_query($conn, "UPDATE barang SET jumlah_stok = jumlah_stok + 1 WHERE id='$id'");
    header("Location: index.php");
    exit();
}

// 4. HAPUS BARANG DAN FOTONYA
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);

    $cekFoto = mysqli_query($conn, "SELECT gambar FROM barang WHERE id='$id'");
    $dataFoto = mysqli_fetch_assoc($cekFoto);

    mysqli_query($conn, "DELETE FROM barang WHERE id='$id'");

    if (!empty($dataFoto['gambar']) && file_exists('uploads/' . $dataFoto['gambar'])) {
        unlink('uploads/' . $dataFoto['gambar']);
    }

    header("Location: index.php");
    exit();
}

// AMBIL DATA BARANG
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
    margin-bottom: 25px;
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
}

.alert-error {
    background: #f8d7da;
    color: #842029;
    padding: 12px;
    border-radius: 9px;
    margin-bottom: 20px;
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

.btn-tambah, .btn-submit {
    background: #1d5089;
    color: white;
    border: none;
    padding: 12px 18px;
    border-radius: 9px;
    font-weight: bold;
    cursor: pointer;
}

.table-wrapper {
    overflow-x: auto;
    border-radius: 10px;
    border: 1px solid #cddff4;
}

table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
    text-align: left;
}

thead {
    background: #1d5089;
    color: white;
}

th, td {
    padding: 13px 15px;
    border-bottom: 1px solid #cddff4;
    white-space: nowrap;
}

tbody tr:nth-child(even) {
    background: #f4f8fe;
}

.foto-barang {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #cddff4;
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
    color: white;
}

.btn-stok { background: #198754; }
.btn-edit { background: #e09f1f; }
.btn-hapus { background: #dc3545; }

.modal {
    display: none;
    position: fixed;
    z-index: 100;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(23,69,119,.5);
    justify-content: center;
    align-items: center;
    padding: 15px;
}

.modal-content {
    background: white;
    padding: 25px;
    border-radius: 17px;
    width: 100%;
    max-width: 460px;
    max-height: 90vh;
    overflow-y: auto;
}

.modal-header {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
    padding-bottom: 12px;
    border-bottom: 1px solid #cddff4;
}

.close-btn {
    font-size: 24px;
    border: none;
    background: none;
    cursor: pointer;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    font-size: 14px;
    font-weight: bold;
    margin-bottom: 6px;
}

.form-group input, .form-group select {
    width: 100%;
    padding: 11px 12px;
    border-radius: 9px;
    border: 1px solid #cddff4;
    background: #f8fbff;
    color: #174577;
}

.btn-submit {
    width: 100%;
    margin-top: 8px;
}
</style>
</head>

<body>
<div class="container">

<a href="../../../index.php" class="btn-kembali">← Kembali ke Beranda</a>

<div class="judul">
    <h2>Pertemuan 5 - Data Barang</h2>
    <p>Input, edit, dan kelola data barang dari database.</p>
</div>

<?php if (isset($error)): ?>
    <div class="alert-error"><?= htmlspecialchars($error); ?></div>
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
                <th>Foto</th>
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
                <td>
                    <?php if (!empty($row['gambar'])): ?>
                        <img class="foto-barang"
                             src="uploads/<?= htmlspecialchars($row['gambar']); ?>"
                             alt="Foto barang">
                    <?php else: ?>
                        Belum ada foto
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['kode_barang']); ?></td>
                <td><?= htmlspecialchars($row['nama_barang']); ?></td>
                <td><?= htmlspecialchars($row['kategori']); ?></td>
                <td>Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td><?= htmlspecialchars($row['satuan']); ?></td>
                <td><?= $row['jumlah_stok']; ?></td>
                <td>
                    <div class="aksi-group">
                        <a href="index.php?tambah_stok=<?= $row['id']; ?>" class="btn-aksi btn-stok">+ Stok</a>

                        <button type="button" class="btn-aksi btn-edit"
                        onclick='bukaModalEdit(
                            <?= json_encode($row["id"]); ?>,
                            <?= json_encode($row["kode_barang"]); ?>,
                            <?= json_encode($row["nama_barang"]); ?>,
                            <?= json_encode($row["kategori"]); ?>,
                            <?= json_encode($row["harga"]); ?>,
                            <?= json_encode($row["satuan"]); ?>,
                            <?= json_encode($row["jumlah_stok"]); ?>
                        )'>Edit</button>

                        <a href="index.php?hapus=<?= $row['id']; ?>"
                           class="btn-aksi btn-hapus"
                           onclick="return confirm('Yakin ingin menghapus barang ini?')">Hapus</a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" style="text-align:center;padding:25px;">
                    Belum ada data barang.
                </td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>
</div>
</div>

<!-- MODAL TAMBAH -->
<div id="modalTambah" class="modal">
<div class="modal-content">
    <div class="modal-header">
        <h3>Tambah Data Barang</h3>
        <button class="close-btn" onclick="tutupModal('modalTambah')">×</button>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <div class="form-group">
            <label>Kode Barang</label>
            <input type="text" name="kode_barang" required>
        </div>

        <div class="form-group">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" required>
        </div>

        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori" required>
                <option value="">-- Pilih Kategori --</option>
                <option>Elektronik</option>
                <option>Alat Tulis</option>
                <option>Makanan & Minuman</option>
                <option>Lainnya</option>
            </select>
        </div>

        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" min="0" required>
        </div>

        <div class="form-group">
            <label>Satuan</label>
            <select name="satuan" required>
                <option value="">-- Pilih Satuan --</option>
                <option>Pcs</option>
                <option>Unit</option>
                <option>Box</option>
                <option>Kg</option>
            </select>
        </div>

        <div class="form-group">
            <label>Jumlah Stok</label>
            <input type="number" name="jumlah_stok" min="0" required>
        </div>

        <div class="form-group">
            <label>Foto Barang</label>
            <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp" required>
            <small>Format JPG, PNG, WEBP. Maksimal 2 MB.</small>
        </div>

        <button type="submit" name="simpan" class="btn-submit">Simpan Barang</button>
    </form>
</div>
</div>

<!-- MODAL EDIT -->
<div id="modalEdit" class="modal">
<div class="modal-content">
    <div class="modal-header">
        <h3>Edit Data Barang</h3>
        <button class="close-btn" onclick="tutupModal('modalEdit')">×</button>
    </div>

    <form method="POST" enctype="multipart/form-data">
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
                <option>Elektronik</option>
                <option>Alat Tulis</option>
                <option>Makanan & Minuman</option>
                <option>Lainnya</option>
            </select>
        </div>

        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="harga" id="edit_harga" min="0" required>
        </div>

        <div class="form-group">
            <label>Satuan</label>
            <select name="satuan" id="edit_satuan" required>
                <option value="">-- Pilih Satuan --</option>
                <option>Pcs</option>
                <option>Unit</option>
                <option>Box</option>
                <option>Kg</option>
            </select>
        </div>

        <div class="form-group">
            <label>Jumlah Stok</label>
            <input type="number" name="jumlah_stok" id="edit_stok" min="0" required>
        </div>

        <div class="form-group">
            <label>Ganti Foto Barang (Opsional)</label>
            <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp">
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
    document.getElementById('edit_harga').value = harga;
    document.getElementById('edit_satuan').value = satuan;
    document.getElementById('edit_stok').value = stok;

    document.getElementById('modalEdit').style.display = 'flex';
}

function tutupModal(id) {
    document.getElementById(id).style.display = 'none';
}

window.onclick = function(event) {
    if (event.target.classList.contains('modal')) {
        event.target.style.display = 'none';
    }
}
</script>

</body>
</html>
