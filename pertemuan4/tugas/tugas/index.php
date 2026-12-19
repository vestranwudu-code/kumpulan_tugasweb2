<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kumpulan Tugas Pertemuan 4</title>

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

        .daftar {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .card {
            background: white;
            border: 1px solid #cddff4;
            border-radius: 17px;
            padding: 24px 22px;
            min-height: 190px;
        }

        .card span {
            display: inline-block;
            background: #dceafa;
            padding: 7px 12px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: bold;
        }

        .card h3 {
            margin: 15px 0 12px;
            font-size: 22px;
        }

        .card p {
            color: #52677f;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .card a {
            display: inline-block;
            background: #1d5089;
            color: white;
            text-decoration: none;
            padding: 14px 20px;
            border-radius: 9px;
            font-weight: bold;
        }

        .card a:hover {
            background: #123d6d;
        }

        @media (max-width: 650px) {
            .daftar {
                grid-template-columns: 1fr;
            }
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
        <h2>Kumpulan Tugas Pertemuan 4</h2>
        <p>Daftar tugas pemrograman berbasis web.</p>
    </div>

    <div class="daftar">

        <div class="card">
            <span>SOAL 1</span>
            <h3>Status Kelulusan</h3>
            <p>Menentukan status kelulusan berdasarkan nilai.</p>
            <a href="soal1.php">Lihat Tugas →</a>
        </div>

        <div class="card">
            <span>SOAL 2</span>
            <h3>Menentukan Grade</h3>
            <p>Menentukan grade mahasiswa berdasarkan nilai.</p>
            <a href="soal2.php">Lihat Tugas →</a>
        </div>

        <div class="card">
            <span>SOAL 3</span>
            <h3>Data Mahasiswa</h3>
            <p>Input NPM, nama dan nilai mahasiswa.</p>
            <a href="soal3.php">Lihat Tugas →</a>
        </div>

        <div class="card">
            <span>SOAL 4</span>
            <h3>Positif, Negatif atau Nol</h3>
            <p>Mengecek jenis bilangan yang dimasukkan.</p>
            <a href="soal4.php">Lihat Tugas →</a>
        </div>

        <div class="card">
            <span>SOAL 5</span>
            <h3>Perulangan 1 sampai N</h3>
            <p>Menampilkan angka menggunakan perulangan for.</p>
            <a href="soal5.php">Lihat Tugas →</a>
        </div>

        <div class="card">
            <span>SOAL 6</span>
            <h3>Bilangan Ganjil</h3>
            <p>Menampilkan bilangan ganjil dari 1 sampai N.</p>
            <a href="soal6.php">Lihat Tugas →</a>
        </div>

        <div class="card">
            <span>SOAL 7</span>
            <h3>Tabel Perkalian</h3>
            <p>Menampilkan tabel perkalian 1 sampai 10.</p>
            <a href="soal7.php">Lihat Tugas →</a>
        </div>

    </div>

</div>

</body>
</html>