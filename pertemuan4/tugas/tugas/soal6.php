
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Bilangan Ganjil</title>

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
            line-height: 1.8;
        }
    </style>
</head>

<body>

<div class="container">

    <a href="index.php" class="kembali">← Kembali</a>

    <h2>Menampilkan Bilangan Ganjil</h2>

    <form method="POST">

        Masukkan Angka:
        <input type="number" name="angka" min="1" required>

        <button type="submit" name="tampil">
            Tampilkan
        </button>

    </form>

    <?php
    if (isset($_POST['tampil'])) {

        $n = $_POST['angka'];

        echo "<div class='hasil'>";
        echo "<h3>Hasil Bilangan Ganjil</h3>";

        for ($i = 1; $i <= $n; $i += 2) {
            echo $i . "<br>";
        }

        echo "</div>";
    }
    ?>

</div>

</body>
</html>
