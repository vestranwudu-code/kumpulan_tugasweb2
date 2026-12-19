
<?php
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: transaksi.php");
    exit;
}

$nama = trim($_POST['nama_pelanggan'] ?? '');
$menu_ids = $_POST['menu_id'] ?? [];
$jumlahs = $_POST['jumlah'] ?? [];

if ($nama == '' || empty($menu_ids) ||
    count($menu_ids) != count($jumlahs)) {
    die("Data transaksi tidak lengkap!");
}

$items = [];
$total = 0;
$stok_dibutuhkan = [];

foreach ($menu_ids as $i => $id) {

    $id = (int) $id;
    $jumlah = (int) $jumlahs[$i];

    if ($id <= 0 || $jumlah <= 0) {
        die("Data menu atau jumlah tidak valid!");
    }

    if (!isset($stok_dibutuhkan[$id])) {
        $stok_dibutuhkan[$id] = 0;
    }

    $stok_dibutuhkan[$id] += $jumlah;

    $items[] = [
        'menu_id' => $id,
        'jumlah' => $jumlah
    ];
}

mysqli_begin_transaction($conn);

try {

    // VALIDASI STOK SEMUA MENU
    $stmt = mysqli_prepare($conn,
        "SELECT nama_menu, harga, stok
         FROM menus WHERE id=? FOR UPDATE");

    foreach ($stok_dibutuhkan as $id => $qty) {

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $menu = mysqli_fetch_assoc($result);

        if (!$menu) {
            throw new Exception("Menu tidak ditemukan!");
        }

        if ($qty > $menu['stok']) {
            throw new Exception(
                "Stok " . $menu['nama_menu'] . " tidak mencukupi!"
            );
        }
    }

    mysqli_stmt_close($stmt);

    // AMBIL HARGA TERKINI
    $harga_menu = [];

    foreach ($stok_dibutuhkan as $id => $qty) {

        $stmt = mysqli_prepare($conn,
            "SELECT harga FROM menus WHERE id=?");

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($result);

        $harga_menu[$id] = $row['harga'];

        mysqli_stmt_close($stmt);
    }

    // HITUNG TOTAL
    foreach ($items as $item) {

        $id = $item['menu_id'];
        $jumlah = $item['jumlah'];

        $subtotal = $harga_menu[$id] * $jumlah;

        $total += $subtotal;
    }

    // BUAT KODE TRANSAKSI
    $kode = "TRX-" . date("Ymd") . "-" .
            strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

    // SIMPAN TRANSAKSI
    $stmt = mysqli_prepare($conn,
        "INSERT INTO transaksi
        (kode_transaksi, nama_pelanggan, total_bayar)
        VALUES (?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "ssi",
        $kode, $nama, $total);

    mysqli_stmt_execute($stmt);

    $transaksi_id = mysqli_insert_id($conn);

    mysqli_stmt_close($stmt);

    // SIMPAN DETAIL TRANSAKSI
    $stmt_detail = mysqli_prepare($conn,
        "INSERT INTO detail_transaksi
        (transaksi_id, menu_id, harga_satuan, jumlah, subtotal)
        VALUES (?, ?, ?, ?, ?)");

    foreach ($items as $item) {

        $id = $item['menu_id'];
        $jumlah = $item['jumlah'];
        $harga = $harga_menu[$id];
        $subtotal = $harga * $jumlah;

        mysqli_stmt_bind_param($stmt_detail, "iiiii",
            $transaksi_id, $id, $harga, $jumlah, $subtotal);

        mysqli_stmt_execute($stmt_detail);
    }

    mysqli_stmt_close($stmt_detail);

    // KURANGI STOK
    $stmt_stok = mysqli_prepare($conn,
        "UPDATE menus SET stok = stok - ? WHERE id = ?");

    foreach ($stok_dibutuhkan as $id => $qty) {

        mysqli_stmt_bind_param($stmt_stok, "ii",
            $qty, $id);

        mysqli_stmt_execute($stmt_stok);
    }

    mysqli_stmt_close($stmt_stok);

    // SIMPAN SEMUA PERUBAHAN
    mysqli_commit($conn);

    header("Location: detail.php?id=" . $transaksi_id);
    exit;

} catch (Throwable $e) {

    mysqli_rollback($conn);

    die(
        "Transaksi gagal disimpan: " .
        htmlspecialchars($e->getMessage()) .
        "<br><br><a href='transaksi.php'>Kembali ke Kasir</a>"
    );
}
?>
