<?php
include 'cek_akses.php';
batasiRole(['kasir']);

$result = mysqli_query($conn, "SELECT * FROM menus ORDER BY nama_menu ASC");
$menu_list = [];
while ($row = mysqli_fetch_assoc($result)) {
    $menu_list[] = $row;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kasir - Kedai Kopi Senja</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f8f6f2; color: #333; }
        nav { background: #4a2c2a; padding: 12px; border-radius: 6px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        nav a { color: #fff; text-decoration: none; margin-right: 18px; font-weight: bold; }
        .user-info { color: #f5deb3; font-size: 14px; }
        .card { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        table { width: 100%; border-collapse: collapse; margin: 15px 0; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; vertical-align: middle; }
        th { background: #6f4e37; color: #fff; }
        input, select { padding: 7px; width: 95%; box-sizing: border-box; }
        .btn { background: #6f4e37; color: #fff; border: none; padding: 8px 14px; cursor: pointer; border-radius: 4px; }
        .btn-add { background: #2e7d32; }
        .btn-del { background: #c0392b; }
        .alert-error { padding: 12px; background: #f8d7da; color: #721c24; border-radius: 5px; margin-bottom: 15px; }
        .total-box { font-size: 1.3em; font-weight: bold; text-align: right; margin-top: 15px; }
        .preview-img { width: 50px; height: 50px; object-fit: cover; border-radius: 4px; border: 1px solid #ccc; display: none; }
    </style>
</head>
<body>

<nav>
    <div>
        <a href="index.php">Kasir</a>
        <a href="riwayat.php">Riwayat Transaksi</a>
    </div>
    <div class="user-info">
        Kasir: <strong><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></strong> |
        <a href="logout.php" style="color:#ff8a80; margin-left:8px;">Logout</a>
    </div>
</nav>

<div class="card">
    <h2>Form Transaksi Kasir</h2>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert-error"><?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <form action="proses_transaksi.php" method="POST">
        <label><strong>Nama Pelanggan:</strong></label><br>
        <input type="text" name="nama_pelanggan" required placeholder="Masukkan nama pelanggan" style="width: 300px; margin-top: 5px;"><br><br>

        <button type="button" class="btn btn-add" onclick="tambahBaris()">+ Tambah Item</button>

        <table>
            <thead>
                <tr>
                    <th style="width: 8%;">Foto</th>
                    <th style="width: 35%;">Menu</th>
                    <th style="width: 18%;">Harga Satuan</th>
                    <th style="width: 14%;">Jumlah</th>
                    <th style="width: 20%;">Subtotal</th>
                    <th style="width: 5%;">Aksi</th>
                </tr>
            </thead>
            <tbody id="body-item"></tbody>
        </table>

        <div class="total-box">
            Total Bayar: Rp <span id="tampil-total">0</span>
            <input type="hidden" name="total_bayar" id="input-total" value="0">
        </div>

        <br>
        <button type="submit" class="btn" style="font-size: 16px;">Simpan Transaksi</button>
    </form>
</div>

<script>
const daftarMenu = <?= json_encode($menu_list) ?>;

function formatRupiah(angka) {
    return new Intl.NumberFormat('id-ID').format(angka);
}

function tambahBaris() {
    const tbody = document.getElementById('body-item');
    const tr = document.createElement('tr');

    let options = '<option value="" data-harga="0" data-gambar="">-- Pilih Menu --</option>';
    daftarMenu.forEach(m => {
        const gbr = m.gambar ? m.gambar : '';
        options += `<option value="${m.id}" data-harga="${m.harga}" data-gambar="${gbr}">${m.nama_menu} (Stok: ${m.stok})</option>`;
    });

    tr.innerHTML = `
        <td style="text-align:center;">
            <img src="" class="preview-img" alt="Menu">
        </td>
        <td>
            <select name="menu_id[]" class="select-menu" required onchange="hitungBaris(this)">
                ${options}
            </select>
        </td>
        <td><input type="text" class="harga-tampil" readonly value="0"></td>
        <td><input type="number" name="jumlah[]" class="input-jumlah" min="1" value="1" required oninput="hitungBaris(this)"></td>
        <td>
            <input type="text" class="subtotal-tampil" readonly value="0">
            <input type="hidden" class="subtotal-asli" value="0">
        </td>
        <td><button type="button" class="btn btn-del" onclick="hapusBaris(this)">X</button></td>
    `;
    tbody.appendChild(tr);
}

function hitungBaris(el) {
    const tr = el.closest('tr');
    const select = tr.querySelector('.select-menu');
    const opt = select.options[select.selectedIndex];
    const harga = parseInt(opt.getAttribute('data-harga')) || 0;
    const gambar = opt.getAttribute('data-gambar');
    const imgEl = tr.querySelector('.preview-img');

    if (gambar) {
        imgEl.src = 'uploads/' + gambar;
        imgEl.style.display = 'inline-block';
    } else {
        imgEl.style.display = 'none';
    }

    const jumlah = parseInt(tr.querySelector('.input-jumlah').value) || 0;
    const subtotal = harga * jumlah;

    tr.querySelector('.harga-tampil').value = formatRupiah(harga);
    tr.querySelector('.subtotal-tampil').value = formatRupiah(subtotal);
    tr.querySelector('.subtotal-asli').value = subtotal;

    hitungTotal();
}

function hapusBaris(btn) {
    const tbody = document.getElementById('body-item');
    if (tbody.rows.length > 1) {
        btn.closest('tr').remove();
        hitungTotal();
    } else {
        alert("Minimal harus ada 1 baris item.");
    }
}

function hitungTotal() {
    let total = 0;
    document.querySelectorAll('.subtotal-asli').forEach(input => {
        total += parseInt(input.value) || 0;
    });
    document.getElementById('tampil-total').innerText = formatRupiah(total);
    document.getElementById('input-total').value = total;
}

window.onload = tambahBaris;
</script>

</body>
</html>