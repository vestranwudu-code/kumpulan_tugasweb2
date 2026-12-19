
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bilangan</title>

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
            margin: 10px 0;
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
            text-align: center;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="index.php" class="kembali">← Kembali</a>

    <h2>Positif, Negatif atau Nol</h2>

    <form method="POST">

        Masukkan Angka:
        <input type="number" name="angka" required>

        <button type="submit" name="cek">
            Cek Bilangan
        </button>

    </form>

    <?php
    if (isset($_POST['cek'])) {

        $angka = $_POST['angka'];

        echo "<div class='hasil'>";
        echo "<h3>Hasil Pemeriksaan</h3>";

        if ($angka > 0) {
            echo "<b>Bilangan Positif</b>";
        } elseif ($angka < 0) {
            echo "<b>Bilangan Negatif</b>";
        } else {
            echo "<b>Bilangan Nol</b>";
        }

        echo "</div>";
    }
    ?>

</div>

</body>
</html>
