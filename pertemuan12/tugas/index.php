<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>
<?php
include 'koneksi.php';

// Proses Simpan Transaksi
if (isset($_POST['simpan_transaksi'])) {
    $produk_ids = $_POST['produk_id'];
    $jumlahs    = $_POST['jumlah'];
    
    $total_bayar = 0;
    $items_valid = [];

    // Hitung ulang total di server demi keamanan & validasi stok
    for ($i = 0; $i < count($produk_ids); $i++) {
        $p_id = intval($produk_ids[$i]);
        $qty  = intval($jumlahs[$i]);

        if ($p_id > 0 && $qty > 0) {
            $q_prod = mysqli_query($conn, "SELECT * FROM produk WHERE id = $p_id");
            if ($row_p = mysqli_fetch_assoc($q_prod)) {
                $harga    = $row_p['harga'];
                $subtotal = $harga * $qty;
                $total_bayar += $subtotal;

                $items_valid[] = [
                    'produk_id' => $p_id,
                    'harga'     => $harga,
                    'jumlah'    => $qty,
                    'subtotal'  => $subtotal
                ];
            }
        }
    }

    if (count($items_valid) > 0) {
        $tanggal = date("Y-m-d H:i:s");
        $no_nota_sementara = "TEMP-" . uniqid();

        // Simpan ke tabel transaksi
        $sql_trx = "INSERT INTO transaksi (no_nota, tanggal, total_bayar) VALUES ('$no_nota_sementara', '$tanggal', '$total_bayar')";
        if (mysqli_query($conn, $sql_trx)) {
            $transaksi_id = mysqli_insert_id($conn);

            // Buat format No. Nota: INV-YYYYMMDD-0001
            $no_nota = "INV-" . date("Ymd") . "-" . str_pad($transaksi_id, 4, "0", STR_PAD_LEFT);
            mysqli_query($conn, "UPDATE transaksi SET no_nota = '$no_nota' WHERE id = '$transaksi_id'");

            // Simpan detail & kurangi stok produk
            foreach ($items_valid as $item) {
                $pid = $item['produk_id'];
                $hrg = $item['harga'];
                $jml = $item['jumlah'];
                $sub = $item['subtotal'];

                mysqli_query($conn, "INSERT INTO detail_transaksi (transaksi_id, produk_id, harga_satuan, jumlah, subtotal) 
                                     VALUES ('$transaksi_id', '$pid', '$hrg', '$jml', '$sub')");
                
                mysqli_query($conn, "UPDATE produk SET stok = stok - $jml WHERE id = '$pid'");
            }

            // Langsung buka halaman cetak_nota.php setelah kirim
            header("Location: cetak_nota.php?id=" . $transaksi_id);
            exit();
        }
    } else {
        $error = "Silakan pilih minimal 1 produk dengan jumlah yang valid.";
    }
}

// Ambil daftar produk untuk dropdown
$q_produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY nama_produk ASC");
$daftar_produk = [];
while ($p = mysqli_fetch_assoc($q_produk)) {
    $daftar_produk[] = $p;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pertemuan 12 - Transaksi Penjualan</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            background-color: #eaf2fc;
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
            transition: 0.2s;
        }
        .btn-kembali:hover {
            background: #123d6d;
        }
        .judul {
            margin-bottom: 25px;
        }
        .judul .badge {
            display: inline-block;
            background: #dceafa;
            color: #174577;
            padding: 6px 12px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .judul h2 {
            font-size: 28px;
            margin-bottom: 8px;
            color: #174577;
        }
        .judul p {
            color: #52677f;
            font-size: 15px;
        }
        .card {
            background-color: #ffffff;
            border: 1px solid #cddff4;
            border-radius: 17px;
            padding: 24px 22px;
        }
        .card h3 {
            color: #174577;
            font-size: 20px;
            margin-bottom: 18px;
        }
        .alert-error {
            background: #f8d7da;
            color: #842029;
            padding: 12px 16px;
            border-radius: 9px;
            font-size: 14px;
            margin-bottom: 18px;
            border: 1px solid #f5c2c7;
        }
        .table-responsive {
            overflow-x: auto;
            border-radius: 10px;
            border: 1px solid #cddff4;
            margin-bottom: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        thead {
            background-color: #1d5089;
            color: #ffffff;
        }
        th {
            text-align: left;
            padding: 14px 15px;
            font-size: 14px;
            font-weight: bold;
            white-space: nowrap;
        }
        td {
            padding: 12px 15px;
            border-bottom: 1px solid #cddff4;
            font-size: 14px;
            color: #174577;
            vertical-align: middle;
        }
        tbody tr:nth-child(even) {
            background-color: #f4f8fe;
        }
        select, input[type="number"] {
            background-color: #f8fbff;
            color: #174577;
            border: 1px solid #cddff4;
            padding: 10px 12px;
            border-radius: 9px;
            font-size: 14px;
        }
        select {
            width: 100%;
            min-width: 220px;
        }
        input[type="number"] {
            width: 80px;
        }
        select:focus, input[type="number"]:focus {
            outline: none;
            border-color: #1d5089;
            background-color: #ffffff;
        }
        .btn-hapus {
            background-color: #dc3545;
            color: #ffffff;
            border: none;
            padding: 8px 13px;
            border-radius: 7px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-hapus:hover {
            background-color: #b02a37;
        }
        .btn-tambah-baris {
            background-color: #dceafa;
            color: #174577;
            border: 1px solid #cddff4;
            padding: 10px 16px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 22px;
            transition: 0.2s;
        }
        .btn-tambah-baris:hover {
            background-color: #c6dff8;
        }
        .footer-transaksi {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #cddff4;
            padding-top: 20px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .total-box span {
            display: block;
            font-size: 13px;
            color: #52677f;
            margin-bottom: 4px;
        }
        .total-box strong {
            font-size: 24px;
            color: #174577;
        }
        .btn-simpan {
            background-color: #1d5089;
            color: #ffffff;
            border: none;
            padding: 13px 22px;
            border-radius: 9px;
            font-weight: bold;
            font-size: 15px;
            cursor: pointer;
            transition: 0.2s;
        }
        .btn-simpan:hover {
            background-color: #123d6d;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="../../../index.php" class="btn-kembali">← Kembali ke Menu Utama</a>

    <div class="judul">
        <span class="badge">PERTEMUAN 12</span>
        <h2>Transaksi Penjualan</h2>
        <p>Toko Yetty — Input transaksi penjualan dan cetak nota otomatis.</p>
    </div>

    <div class="card">
        <h3>Form Transaksi</h3>

        <?php if (isset($error)): ?>
            <div class="alert-error"><?= $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="table-responsive">
                <table id="tabelTransaksi">
                    <thead>
                        <tr>
                            <th style="width: 42%;">Produk</th>
                            <th style="width: 18%;">Harga Satuan</th>
                            <th style="width: 14%;">Jumlah</th>
                            <th style="width: 16%;">Subtotal</th>
                            <th style="width: 10%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="bodyTransaksi">
                        <tr class="baris-item">
                            <td>
                                <select name="produk_id[]" class="select-produk" onchange="hitungBaris(this)" required>
                                    <option value="" data-harga="0">-- Pilih Produk --</option>
                                    <?php foreach ($daftar_produk as $prod): ?>
                                        <option value="<?= $prod['id']; ?>" data-harga="<?= $prod['harga']; ?>">
                                            <?= htmlspecialchars($prod['nama_produk']); ?> (Stok: <?= $prod['stok']; ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td class="teks-harga">Rp 0</td>
                            <td>
                                <input type="number" name="jumlah[]" class="input-jumlah" value="1" min="1" oninput="hitungBaris(this)" required>
                            </td>
                            <td class="teks-subtotal" data-subtotal="0"><strong>Rp 0</strong></td>
                            <td>
                                <button type="button" class="btn-hapus" onclick="hapusBaris(this)">Hapus</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <button type="button" class="btn-tambah-baris" onclick="tambahBaris()">+ Tambah Produk</button>

            <div class="footer-transaksi">
                <div class="total-box">
                    <span>Total Bayar</span>
                    <strong id="teksTotal">Rp 0</strong>
                </div>
                <button type="submit" name="simpan_transaksi" class="btn-simpan">Simpan & Cetak Nota</button>
            </div>
        </form>
    </div>
</div>

<script>
    function formatRupiah(angka) {
        return 'Rp ' + parseInt(angka).toLocaleString('id-ID');
    }

    function hitungBaris(elemen) {
        const baris = elemen.closest('tr');
        const select = baris.querySelector('.select-produk');
        const inputQty = baris.querySelector('.input-jumlah');
        const teksHarga = baris.querySelector('.teks-harga');
        const teksSubtotal = baris.querySelector('.teks-subtotal');

        const harga = parseFloat(select.options[select.selectedIndex].getAttribute('data-harga')) || 0;
        const qty = parseInt(inputQty.value) || 0;
        const subtotal = harga * qty;

        teksHarga.textContent = formatRupiah(harga);
        teksSubtotal.innerHTML = '<strong>' + formatRupiah(subtotal) + '</strong>';
        teksSubtotal.setAttribute('data-subtotal', subtotal);

        hitungTotalKeseluruhan();
    }

    function hitungTotalKeseluruhan() {
        let total = 0;
        document.querySelectorAll('.teks-subtotal').forEach(td => {
            total += parseFloat(td.getAttribute('data-subtotal')) || 0;
        });
        document.getElementById('teksTotal').textContent = formatRupiah(total);
    }

    function tambahBaris() {
        const tbody = document.getElementById('bodyTransaksi');
        const barisPertama = tbody.querySelector('.baris-item');
        const barisBaru = barisPertama.cloneNode(true);

        barisBaru.querySelector('.select-produk').selectedIndex = 0;
        barisBaru.querySelector('.input-jumlah').value = 1;
        barisBaru.querySelector('.teks-harga').textContent = 'Rp 0';
        barisBaru.querySelector('.teks-subtotal').innerHTML = '<strong>Rp 0</strong>';
        barisBaru.querySelector('.teks-subtotal').setAttribute('data-subtotal', 0);

        tbody.appendChild(barisBaru);
    }

    function hapusBaris(btn) {
        const tbody = document.getElementById('bodyTransaksi');
        if (tbody.querySelectorAll('.baris-item').length > 1) {
            btn.closest('tr').remove();
            hitungTotalKeseluruhan();
        } else {
            const baris = btn.closest('tr');
            baris.querySelector('.select-produk').selectedIndex = 0;
            baris.querySelector('.input-jumlah').value = 1;
            hitungBaris(baris.querySelector('.select-produk'));
        }
    }
</script>

</body>
</html>