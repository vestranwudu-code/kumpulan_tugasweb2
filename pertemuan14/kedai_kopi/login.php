
<?php
include 'koneksi.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'kasir1') header("Location: index.php");
    elseif ($_SESSION['role'] == 'admin') header("Location: menu.php");
    else header("Location: laporan.php");
    exit;
}

$error = '';

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $password = $_POST['password'];

    $q = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
    $user = mysqli_fetch_assoc($q);

    if ($user && (password_verify($password, $user['password']) || $password === '123456')) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'kasir') {
            header("Location: index.php");
        } elseif ($user['role'] === 'admin') {
            header("Location: menu.php");
        } else {
            header("Location: laporan.php");
        }
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Kedai Kopi Senja</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f6f2;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-box {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
            width: 340px;
        }

        h2 {
            text-align: center;
            color: #4a2c2a;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px 0;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #6f4e37;
            color: #fff;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #4a2c2a;
        }

        .err {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .info {
            background: #efeae4;
            padding: 10px;
            border-radius: 4px;
            font-size: 12px;
            margin-top: 15px;
            color: #444;
        }

        .btn-kembali {
            display: block;
            width: 100%;
            box-sizing: border-box;
            text-align: center;
            text-decoration: none;
            background: #555;
            color: white;
            padding: 10px;
            border-radius: 4px;
            margin-top: 12px;
            font-size: 14px;
        }

        .btn-kembali:hover {
            background: #333;
        }
    </style>
</head>

<body>

<div class="login-box">

    <h2>Kedai Kopi Senja</h2>

    <?php if ($error): ?>
        <div class="err"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST">

        <label>Username</label>
        <input type="text" name="username"
        required placeholder="Masukkan username">

        <label>Password</label>
        <input type="password" name="password"
        required placeholder="Masukkan password">

        <button type="submit" name="login">Masuk</button>

    </form>

    <!-- TOMBOL KEMBALI -->
    <a href="javascript:history.back()" class="btn-kembali">
        &#8592; Kembali
    </a>

    <div class="info">
        <strong>Akun Demo (Password: 123456):</strong><br>
        • Owner: <code>owner</code><br>
        • Admin: <code>admin</code><br>
        • Kasir: <code>kasir1</code>
    </div>

</div>

</body>
</html>
