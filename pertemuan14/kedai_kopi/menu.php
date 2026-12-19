<?php
include 'cek_akses.php';
batasiRole(['admin', 'owner']);

$is_admin = ($_SESSION['role'] === 'admin');

// Proses Tambah Menu (Khusus Admin)
if ($is_admin && isset($_POST['tambah'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_menu']);
    $kategori = $_POST['kategori'];
    $harga    = (int)$_POST['harga'];
    $stok     = (int)$_POST['stok'];
    $gambar   = null;

    if (!empty($_FILES['gambar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $nama_file = time() . "_" . preg_replace('/[^a-zA-Z0-9.]/', '_', $_FILES['gambar']['name']);
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/" . $nama_file)) {
                $gambar = $nama_file;
            }
        }
    }

    $val_gambar = $gambar ? "'$gambar'" : "NULL";
    mysqli_query($conn, "INSERT INTO menus (nama_menu, kategori, harga, stok, gambar) VALUES ('$nama', '$kategori', $harga, $stok, $val_gambar)");
    header("Location: menu.php");
    exit;
}

// Proses Update Menu (Khusus Admin)
if ($is_admin && isset($_POST['update'])) {
    $id       = (int)$_POST['id'];
    $nama     = mysqli_real_escape_string($conn, $_POST['nama_menu']);
    $kategori = $_POST['kategori'];
    $harga    = (int)$_POST['harga'];
    $stok     = (int)$_POST['stok'];

    $sql_gambar = "";
    if (!empty($_FILES['gambar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $nama_file = time() . "_" . preg_replace('/[^a-zA-Z0-9.]/', '_', $_FILES['gambar']['name']);
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/" . $nama_file)) {
                // Hapus foto lama jika ada
                $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM menus WHERE id=$id"));
                if (!empty($old['gambar']) && file_exists("uploads/" . $old['gambar'])) {
                    unlink("uploads/" . $old['gambar']);
                }
                $sql_gambar = ", gambar='$nama_file'";
            }
        }
    }

    mysqli_query($conn, "UPDATE menus SET nama_menu='$nama', kategori='$kategori', harga=$harga, stok=$stok $sql_gambar WHERE id=$id");
    header("Location: menu.php");
    exit;
}

// Proses Hapus Menu (Khusus Admin)
if ($is_admin && isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT gambar FROM menus WHERE id=$id"));
    if (!empty($old['gambar']) && file_exists("uploads/" . $old['gambar'])) {
        unlink("uploads/" . $old['gambar']);
    }
    mysqli_query($conn, "DELETE FROM menus WHERE id=$id");
    header("Location: menu.php");
    exit;
}

$edit_data = null;
if ($is_admin && isset($_GET['edit'])) {
    $id = (int)$_GET['edit'];
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM menus WHERE id=$id"));
}

$menus = mysqli_query($conn, "SELECT * FROM menus ORDER BY kategori, nama_menu");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Menu - Kedai Kopi Senja</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f8f6f2; color: #333; }
        nav { background: #4a2c2a; padding: 12px; border-radius: 6px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        nav a { color: #fff; text-decoration: none; margin-right: 18px; font-weight: bold; }
        .user-info { color: #f5deb3; font-size: 14px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); margin-bottom: 20px; }
        input, select, button { padding: 8px; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; vertical-align: middle; }
        th { background: #6f4e37; color: #fff; }
        .btn { background: #6f4e37; color: #fff; border: none; cursor: pointer; border-radius: 4px; text-decoration: none; padding: 6px 12px; display: inline-block; }
        .btn-danger { background: #c0392b; }
        .btn-warn { background: #d35400; }
        .thumb { width: 65px; height: 65px; object-fit: cover; border-radius: 6px; border: 1px solid #ccc; }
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

<?php if ($is_admin): ?>
<div class="card">
    <h2><?= $edit_data ? 'Edit Menu' : 'Tambah Menu Baru' ?></h2>
    <form method="POST" enctype="multipart/form-data">
        <?php if ($edit_data): ?>
            <input type="hidden" name="id" value="<?= $edit_data['id'] ?>">
        <?php endif; ?>
        
        <label>Nama Menu:</label><br>
        <input type="text" name="nama_menu" required value="<?= $edit_data['nama_menu'] ?? '' ?>" style="width:300px;"><br>

        <label>Kategori:</label><br>
        <select name="kategori" required style="width:318px;">
            <?php
            foreach (['Kopi', 'Non-Kopi', 'Makanan'] as $k) {
                $sel = ($edit_data && $edit_data['kategori'] == $k) ? 'selected' : '';
                echo "<option value='$k' $sel>$k</option>";
            }
            ?>
        </select><br>

        <label>Harga (Rp):</label><br>
        <input type="number" name="harga" required min="0" value="<?= $edit_data['harga'] ?? '' ?>" style="width:300px;"><br>

        <label>Stok:</label><br>
        <input type="number" name="stok" required min="0" value="<?= $edit_data['stok'] ?? '' ?>" style="width:300px;"><br>

        <label>Gambar Menu (JPG/PNG/WEBP):</label><br>
        <input type="file" name="gambar" accept="image/*"><br>
        <?php if (!empty($edit_data['gambar'])): ?>
            <img src="uploads/<?= htmlspecialchars($edit_data['gambar']) ?>" class="thumb" alt="Preview"><br>
        <?php endif; ?>

        <br>
        <button type="submit" name="<?= $edit_data ? 'update' : 'tambah' ?>" class="btn">
            <?= $edit_data ? 'Simpan Perubahan' : 'Tambah Menu' ?>
        </button>
        <?php if ($edit_data): ?>
            <a href="menu.php" class="btn btn-danger">Batal</a>
        <?php endif; ?>
    </form>
</div>
<?php endif; ?>

<div class="card">
    <h2>Daftar Menu Kedai Kopi Senja</h2>
    <table>
        <tr>
            <th>No</th>
            <th>Gambar</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Sisa Stok</th>
            <?php if ($is_admin): ?><th>Aksi</th><?php endif; ?>
        </tr>
        <?php $no = 1; while ($row = mysqli_fetch_assoc($menus)): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td>
                <?php if (!empty($row['gambar']) && file_exists("uploads/" . $row['gambar'])): ?>
                    <img src="uploads/<?= htmlspecialchars($row['gambar']) ?>" class="thumb" alt="<?= htmlspecialchars($row['nama_menu']) ?>">
                <?php else: ?>
                    <span style="color:#888; font-size:12px;">Tanpa Gambar</span>
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($row['nama_menu']) ?></td>
            <td><?= $row['kategori'] ?></td>
            <td>Rp <?= number_format($row['harga'], 0, ',', '.') ?></td>
            <td><?= $row['stok'] ?></td>
            <?php if ($is_admin): ?>
            <td>
                <a href="menu.php?edit=<?= $row['id'] ?>" class="btn btn-warn">Edit</a>
                <a href="menu.php?hapus=<?= $row['id'] ?>" class="btn btn-danger" onclick="return confirm('Hapus menu ini?')">Hapus</a>
            </td>
            <?php endif; ?>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

</body>
</html>