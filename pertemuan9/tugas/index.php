<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<?php
include 'koneksi.php';

// FUNGSI UPLOAD FOTO
function uploadFoto() {
    if (!isset($_FILES['foto']) || $_FILES['foto']['error'] == 4) {
        return null;
    }

    if ($_FILES['foto']['error'] != 0) {
        return false;
    }

    $tmp = $_FILES['foto']['tmp_name'];
    $ukuran = $_FILES['foto']['size'];
    $ekstensi = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));

    $format = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ekstensi, $format) || $ukuran > 2 * 1024 * 1024 || !getimagesize($tmp)) {
        return false;
    }

    $namaBaru = uniqid('mahasiswa_') . '.' . $ekstensi;

    if (move_uploaded_file($tmp, 'uploads/' . $namaBaru)) {
        return $namaBaru;
    }

    return false;
}

// 1. TAMBAH DATA
if (isset($_POST['simpan'])) {
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jk = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $prodi = mysqli_real_escape_string($conn, $_POST['prodi']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);

    $foto = uploadFoto();

    if ($foto === null || $foto === false) {
        $error = "Foto wajib dipilih. Gunakan JPG, PNG, atau WEBP maksimal 2 MB.";
    } else {
        $query = "INSERT INTO mahasiswa
        (nim, nama, jenis_kelamin, prodi, alamat, no_hp, foto)
        VALUES ('$nim', '$nama', '$jk', '$prodi', '$alamat', '$no_hp', '$foto')";

        if (mysqli_query($conn, $query)) {
            header("Location: index.php");
            exit();
        } else {
            unlink('uploads/' . $foto);
            $error = "Gagal menyimpan data: " . mysqli_error($conn);
        }
    }
}

// 2. EDIT DATA
if (isset($_POST['update'])) {
    $id = intval($_POST['id']);
    $nim = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $jk = mysqli_real_escape_string($conn, $_POST['jenis_kelamin']);
    $prodi = mysqli_real_escape_string($conn, $_POST['prodi']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $no_hp = mysqli_real_escape_string($conn, $_POST['no_hp']);

    $fotoBaru = uploadFoto();

    if ($fotoBaru === false) {
        $error = "Foto tidak valid. Gunakan JPG, PNG, atau WEBP maksimal 2 MB.";
    } else {
        $cek = mysqli_query($conn, "SELECT foto FROM mahasiswa WHERE id='$id'");
        $dataLama = mysqli_fetch_assoc($cek);
        $fotoLama = $dataLama['foto'] ?? '';

        if ($fotoBaru !== null) {
            $foto = $fotoBaru;
        } else {
            $foto = $fotoLama;
        }

        $query = "UPDATE mahasiswa SET
            nim='$nim',
            nama='$nama',
            jenis_kelamin='$jk',
            prodi='$prodi',
            alamat='$alamat',
            no_hp='$no_hp',
            foto='$foto'
            WHERE id='$id'";

        if (mysqli_query($conn, $query)) {
            if ($fotoBaru !== null && !empty($fotoLama) &&
                file_exists('uploads/' . $fotoLama)) {
                unlink('uploads/' . $fotoLama);
            }

            header("Location: index.php");
            exit();
        } else {
            if ($fotoBaru !== null) {
                unlink('uploads/' . $fotoBaru);
            }
            $error = "Gagal mengedit data: " . mysqli_error($conn);
        }
    }
}

// 3. HAPUS DATA
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);

    $cek = mysqli_query($conn, "SELECT foto FROM mahasiswa WHERE id='$id'");
    $data = mysqli_fetch_assoc($cek);

    mysqli_query($conn, "DELETE FROM mahasiswa WHERE id='$id'");

    if (!empty($data['foto']) && file_exists('uploads/' . $data['foto'])) {
        unlink('uploads/' . $data['foto']);
    }

    header("Location: index.php");
    exit();
}

// AMBIL DATA
$result = mysqli_query($conn, "SELECT * FROM mahasiswa ORDER BY id ASC");

if (!$result) {
    die("Query Error: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Input Data Mahasiswa</title>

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
    width: 94%;
    max-width: 1150px;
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
}

tbody tr:nth-child(even) {
    background: #f4f8fe;
}

.foto-mahasiswa {
    width: 65px;
    height: 65px;
    object-fit: cover;
    border-radius: 8px;
}

.aksi-group {
    display: flex;
    gap: 6px;
}

.btn-aksi {
    padding: 7px 11px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: bold;
    text-decoration: none;
    border: none;
    cursor: pointer;
    color: white;
}

.btn-edit {
    background: #e09f1f;
}

.btn-hapus {
    background: #dc3545;
}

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

.form-group input,
.form-group select,
.form-group textarea {
    width: 100%;
    padding: 11px 12px;
    border-radius: 9px;
    border: 1px solid #cddff4;
    background: #f8fbff;
    color: #174577;
    font-family: Arial, sans-serif;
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
    <h2>Input Data Mahasiswa</h2>
    <p>Tambah, edit, dan kelola data mahasiswa.</p>
</div>

<?php if (isset($error)): ?>
    <div class="alert-error"><?= htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card-box">

    <div class="top-bar">
        <h3>Daftar Data Mahasiswa</h3>
        <button class="btn-tambah" onclick="bukaModalTambah()">+ Tambah Mahasiswa</button>
    </div>

    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Foto</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Program Studi</th>
                <th>Alamat</th>
                <th>No. HP</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?= $no++; ?></td>
                <td>
                    <?php if (!empty($row['foto'])): ?>
                        <img class="foto-mahasiswa"
                             src="uploads/<?= htmlspecialchars($row['foto']); ?>"
                             alt="Foto mahasiswa">
                    <?php else: ?>
                        Belum ada foto
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['nim']); ?></td>
                <td><?= htmlspecialchars($row['nama']); ?></td>
                <td><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
                <td><?= htmlspecialchars($row['prodi']); ?></td>
                <td><?= htmlspecialchars($row['alamat']); ?></td>
                <td><?= htmlspecialchars($row['no_hp']); ?></td>
                <td>
                    <div class="aksi-group">
                        <button type="button" class="btn-aksi btn-edit"
                        onclick='bukaModalEdit(
                            <?= json_encode($row["id"]); ?>,
                            <?= json_encode($row["nim"]); ?>,
                            <?= json_encode($row["nama"]); ?>,
                            <?= json_encode($row["jenis_kelamin"]); ?>,
                            <?= json_encode($row["prodi"]); ?>,
                            <?= json_encode($row["alamat"]); ?>,
                            <?= json_encode($row["no_hp"]); ?>
                        )'>Edit</button>

                        <a href="index.php?hapus=<?= $row['id']; ?>"
                           class="btn-aksi btn-hapus"
                           onclick="return confirm('Yakin ingin menghapus data mahasiswa ini?')">
                           Hapus
                        </a>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="9" style="text-align:center;padding:25px;">
                    Belum ada data mahasiswa.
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
        <h3>Tambah Data Mahasiswa</h3>
        <button class="close-btn" onclick="tutupModal('modalTambah')">×</button>
    </div>

    <form method="POST" enctype="multipart/form-data">

        <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" required>
        </div>

        <div class="form-group">
            <label>Nama Mahasiswa</label>
            <input type="text" name="nama" required>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" required>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>

        <div class="form-group">
            <label>Program Studi</label>
            <input type="text" name="prodi" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" rows="3" required></textarea>
        </div>

        <div class="form-group">
            <label>Nomor HP</label>
            <input type="tel" name="no_hp" required>
        </div>

        <div class="form-group">
            <label>Foto Mahasiswa</label>
            <input type="file" name="foto"
                   accept="image/jpeg,image/png,image/webp" required>
            <small>JPG, PNG, atau WEBP maksimal 2 MB.</small>
        </div>

        <button type="submit" name="simpan" class="btn-submit">
            Simpan Mahasiswa
        </button>
    </form>
</div>
</div>

<!-- MODAL EDIT -->
<div id="modalEdit" class="modal">
<div class="modal-content">
    <div class="modal-header">
        <h3>Edit Data Mahasiswa</h3>
        <button class="close-btn" onclick="tutupModal('modalEdit')">×</button>
    </div>

    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="id" id="edit_id">

        <div class="form-group">
            <label>NIM</label>
            <input type="text" name="nim" id="edit_nim" required>
        </div>

        <div class="form-group">
            <label>Nama Mahasiswa</label>
            <input type="text" name="nama" id="edit_nama" required>
        </div>

        <div class="form-group">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" id="edit_jk" required>
                <option value="">-- Pilih Jenis Kelamin --</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>

        <div class="form-group">
            <label>Program Studi</label>
            <input type="text" name="prodi" id="edit_prodi" required>
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" id="edit_alamat" rows="3" required></textarea>
        </div>

        <div class="form-group">
            <label>Nomor HP</label>
            <input type="tel" name="no_hp" id="edit_hp" required>
        </div>

        <div class="form-group">
            <label>Ganti Foto (Opsional)</label>
            <input type="file" name="foto"
                   accept="image/jpeg,image/png,image/webp">
        </div>

        <button type="submit" name="update" class="btn-submit">
            Simpan Perubahan
        </button>
    </form>
</div>
</div>

<script>
function bukaModalTambah() {
    document.getElementById('modalTambah').style.display = 'flex';
}

function bukaModalEdit(id, nim, nama, jk, prodi, alamat, hp) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nim').value = nim;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_jk').value = jk;
    document.getElementById('edit_prodi').value = prodi;
    document.getElementById('edit_alamat').value = alamat;
    document.getElementById('edit_hp').value = hp;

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
