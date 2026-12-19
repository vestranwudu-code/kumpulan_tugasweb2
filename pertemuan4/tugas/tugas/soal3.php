
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data Mahasiswa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eaf2fc;
            margin: 0;
            padding: 40px;
            color: #17365d;
        }

        .container {
            width: 350px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #102f55;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #173f6b;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background: #102b4c;
        }

        .kembali {
            display: inline-block;
            margin-bottom: 15px;
            color: #173f6b;
            text-decoration: none;
        }

        .hasil {
            margin-top: 20px;
            padding: 15px;
            background: #eaf2fc;
            border-radius: 5px;
            line-height: 1.8;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="index.php" class="kembali">← Kembali</a>

    <h2>Input Data Mahasiswa</h2>

    <form method="POST">

        NPM:
        <input type="text" name="npm" required>

        Nama:
        <input type="text" name="nama" required>

        Nilai:
        <input type="number" name="nilai" min="0" max="100" required>

        <button type="submit" name="simpan">
            Simpan
        </button>

    </form>

    <?php
    if (isset($_POST['simpan'])) {

        $npm = $_POST['npm'];
        $nama = $_POST['nama'];
        $nilai = $_POST['nilai'];

        echo "<div class='hasil'>";
        echo "<h3>Data Mahasiswa</h3>";

        echo "NPM: " . htmlspecialchars($npm) . "<br>";
        echo "Nama: " . htmlspecialchars($nama) . "<br>";
        echo "Nilai: " . $nilai . "<br>";

        if ($nilai >= 60 && $nilai <= 100) {
            echo "<b>Status: LULUS</b>";
        } elseif ($nilai >= 0 && $nilai < 60) {
            echo "<b>Status: TIDAK LULUS</b>";
        } else {
            echo "Nilai tidak valid";
        }

        echo "</div>";
    }
    ?>

</div>

</body>
</html>
