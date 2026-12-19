<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);


include 'koneksi.php';

$hasil_input = null;
$pesan_sukses = "";

// Proses simpan ke database
if (isset($_POST['simpan'])) {
    $nama        = mysqli_real_escape_string($conn, $_POST['nama']);
    $npm         = mysqli_real_escape_string($conn, $_POST['npm']);
    $mata_kuliah = mysqli_real_escape_string($conn, $_POST['mata_kuliah']);
    $jurusan     = mysqli_real_escape_string($conn, $_POST['jurusan']);

    $query = "INSERT INTO data_diri (nama, npm, mata_kuliah, jurusan) 
              VALUES ('$nama', '$npm', '$mata_kuliah', '$jurusan')";

    if (mysqli_query($conn, $query)) {
        $pesan_sukses = "Data diri berhasil disimpan ke database!";
        $hasil_input = [
            'nama'        => $_POST['nama'],
            'npm'         => $_POST['npm'],
            'mata_kuliah' => $_POST['mata_kuliah'],
            'jurusan'     => $_POST['jurusan']
        ];
    } else {
        $error = "Gagal menyimpan data: " . mysqli_error($conn);
    }
}

// Hapus data (opsional untuk merapikan data uji coba)
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM data_diri WHERE id = $id");
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

// Ambil semua data dari tabel data_diri
$result = mysqli_query($conn, "SELECT * FROM data_diri ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Data Diri</title>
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
            max-width: 900px;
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
            transition: 0.2s;
        }
        .btn-kembali:hover {
            background: #123d6d;
        }
        .judul {
            margin-bottom: 25px;
        }
        .judul h2 {
            font-size: 28px;
            margin-bottom: 8px;
        }
        .judul p {
            color: #52677f;
            font-size: 15px;
        }
        .card {
            background: white;
            border: 1px solid #cddff4;
            border-radius: 17px;
            padding: 24px 25px;
            margin-bottom: 22px;
        }
        .card h3 {
            font-size: 20px;
            margin-bottom: 18px;
            padding-bottom: 10px;
            border-bottom: 1px solid #cddff4;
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
        .form-group input {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #cddff4;
            border-radius: 9px;
            background-color: #f8fbff;
            color: #174577;
            font-size: 14px;
        }
        .form-group input:focus {
            outline: none;
            border-color: #1d5089;
            background-color: white;
        }
        .btn-submit {
            background: #1d5089;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 9px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 5px;
            transition: 0.2s;
        }
        .btn-submit:hover {
            background: #123d6d;
        }

        /* Kotak Hasil Input */
        .hasil-box {
            background: #f4f8fe;
            border: 1px solid #1d5089;
            border-left: 5px solid #1d5089;
            border-radius: 12px;
            padding: 18px 20px;
            margin-bottom: 22px;
        }
        .hasil-box h3 {
            font-size: 18px;
            margin-bottom: 12px;
            color: #174577;
        }
        .hasil-table td {
            padding: 5px 10px 5px 0;
            font-size: 14px;
        }

        /* Tabel Daftar Data dari Database */
        .table-wrapper {
            overflow-x: auto;
            border-radius: 10px;
            border: 1px solid #cddff4;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            font-size: 14px;
        }
        table.data-table thead {
            background: #1d5089;
            color: white;
        }
        table.data-table th, table.data-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #cddff4;
        }
        table.data-table tbody tr:nth-child(even) {
            background-color: #f4f8fe;
        }
        .btn-hapus {
            background: #dc3545;
            color: white;
            text-decoration: none;
            padding: 6px 11px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
        }
        .btn-hapus:hover {
            background: #b02a37;
        }
        .empty-row {
            text-align: center;
            color: #52677f;
            padding: 20px;
        }
    </style>
</head>
<body>

<div class="container">

    <a href="../../../index.php" class="btn-kembali">← Kembali ke Beranda</a>

    <div class="judul">
        <h2>Form Input Data Diri</h2>
        <p>Silakan isi biodata mahasiswa di bawah ini untuk disimpan ke database.</p>
    </div>

    <!-- Form Input -->
    <div class="card">
        <h3>Input Data Mahasiswa</h3>
        <form method="POST" action="">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="form-group">
                <label>NPM</label>
                <input type="text" name="npm" placeholder="Masukkan NPM" required>
            </div>

            <div class="form-group">
                <label>Mata Kuliah</label>
                <input type="text" name="mata_kuliah" placeholder="Masukkan nama mata kuliah" required>
            </div>

            <div class="form-group">
                <label>Jurusan</label>
                <input type="text" name="jurusan" placeholder="Masukkan jurusan" required>
            </div>

            <button type="submit" name="simpan" class="btn-submit">Simpan Data</button>
        </form>
    </div>

    <!-- Hasil Data Diri yang Baru Diinput -->
    <?php if ($hasil_input): ?>
        <div class="hasil-box">
            <h3>Hasil Data Diri (Tersimpan)</h3>
            <table class="hasil-table">
                <tr>
                    <td><strong>Nama</strong></td>
                    <td>: <?= htmlspecialchars($hasil_input['nama']); ?></td>
                </tr>
                <tr>
                    <td><strong>NPM</strong></td>
                    <td>: <?= htmlspecialchars($hasil_input['npm']); ?></td>
                </tr>
                <tr>
                    <td><strong>Mata Kuliah</strong></td>
                    <td>: <?= htmlspecialchars($hasil_input['mata_kuliah']); ?></td>
                </tr>
                <tr>
                    <td><strong>Jurusan</strong></td>
                    <td>: <?= htmlspecialchars($hasil_input['jurusan']); ?></td>
                </tr>
            </table>
        </div>
    <?php endif; ?>

    <!-- Tabel Riwayat Data dari Database -->
    <div class="card">
        <h3>Daftar Data Diri di Database</h3>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>NPM</th>
                        <th>Mata Kuliah</th>
                        <th>Jurusan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><strong><?= htmlspecialchars($row['nama']); ?></strong></td>
                                <td><?= htmlspecialchars($row['npm']); ?></td>
                                <td><?= htmlspecialchars($row['mata_kuliah']); ?></td>
                                <td><?= htmlspecialchars($row['jurusan']); ?></td>
                                <td>
                                    <a href="?hapus=<?= $row['id']; ?>" class="btn-hapus" onclick="return confirm('Hapus data ini?')">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="empty-row">Belum ada data diri yang tersimpan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>