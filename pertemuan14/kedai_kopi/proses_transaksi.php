<?php
include 'cek_akses.php';
batasiRole(['kasir']);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$user_id = (int)($_SESSION['user_id'] ?? 0);

// Pastikan user_id dari session benar-benar ada di tabel users
$cek_user = mysqli_query($conn, "SELECT id FROM users WHERE id = $user_id");
if (mysqli_num_rows($cek_user) === 0) {
    header("Location: logout.php");
    exit;
}

$nama_pelanggan = mysqli_real_escape_string($conn, trim($_POST['nama_pelanggan']));
$menu_ids       = $_POST['menu_id'] ?? [];
$jumlahs        = $_POST['jumlah'] ?? [];

if ($nama_pelanggan === '' || empty($menu_ids)) {
    header("Location: index.php?error=" . urlencode("Nama pelanggan dan item pesanan wajib diisi."));
    exit;
}

$kebutuhan_stok = [];
for ($i = 0; $i < count($menu_ids); $i++) {
    $m_id = (int)$menu_ids[$i];
    $qty  = (int)$jumlahs[$i];
    if ($m_id <= 0 || $qty <= 0) {
        header("Location: index.php?error=" . urlencode("Menu dan jumlah minimal 1 wajib valid."));
        exit;
    }
    $kebutuhan_stok[$m_id] = ($kebutuhan_stok[$m_id] ?? 0) + $qty;
}

$data_menu_db = [];
foreach ($kebutuhan_stok as $m_id => $total_qty) {
    $q = mysqli_query($conn, "SELECT id, nama_menu, harga, stok FROM menus WHERE id = $m_id");
    $menu = mysqli_fetch_assoc($q);

    if (!$menu) {
        header("Location: index.php?error=" . urlencode("Menu tidak ditemukan."));
        exit;
    }

    if ($total_qty > (int)$menu['stok']) {
        $pesan = "Transaksi dibatalkan! Stok '{$menu['nama_menu']}' tidak mencukupi (diminta: $total_qty, tersedia: {$menu['stok']}).";
        header("Location: index.php?error=" . urlencode($pesan));
        exit;
    }
    $data_menu_db[$m_id] = $menu;
}

mysqli_begin_transaction($conn);

try {
    $kode_transaksi = "TRX-" . date('Ymd-His');
    $total_bayar = 0;
    $items_valid = [];

    for ($i = 0; $i < count($menu_ids); $i++) {
        $m_id     = (int)$menu_ids[$i];
        $qty      = (int)$jumlahs[$i];
        $harga    = (int)$data_menu_db[$m_id]['harga'];
        $subtotal = $harga * $qty;
        $total_bayar += $subtotal;

        $items_valid[] = [
            'menu_id'      => $m_id,
            'harga_satuan' => $harga,
            'jumlah'       => $qty,
            'subtotal'     => $subtotal
        ];
    }

    $sql_trx = "INSERT INTO transaksi (kode_transaksi, user_id, nama_pelanggan, total_bayar, tanggal_transaksi) 
                VALUES ('$kode_transaksi', $user_id, '$nama_pelanggan', $total_bayar, NOW())";
    if (!mysqli_query($conn, $sql_trx)) {
        throw new Exception(mysqli_error($conn));
    }
    $transaksi_id = mysqli_insert_id($conn);

    foreach ($items_valid as $item) {
        $m_id     = $item['menu_id'];
        $harga    = $item['harga_satuan'];
        $qty      = $item['jumlah'];
        $subtotal = $item['subtotal'];

        $sql_det = "INSERT INTO detail_transaksis (transaksi_id, menu_id, harga_satuan, jumlah, subtotal)
                    VALUES ($transaksi_id, $m_id, $harga, $qty, $subtotal)";
        if (!mysqli_query($conn, $sql_det)) {
            throw new Exception(mysqli_error($conn));
        }

        $sql_stok = "UPDATE menus SET stok = stok - $qty WHERE id = $m_id";
        if (!mysqli_query($conn, $sql_stok)) {
            throw new Exception(mysqli_error($conn));
        }
    }

    mysqli_commit($conn);
    header("Location: detail.php?id=$transaksi_id&sukses=1");
    exit;

} catch (Exception $e) {
    mysqli_rollback($conn);
    header("Location: index.php?error=" . urlencode("Gagal menyimpan transaksi: " . $e->getMessage()));
    exit;
}
?>