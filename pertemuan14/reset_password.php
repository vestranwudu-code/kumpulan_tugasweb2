
<?php
include 'koneksi.php';

// Password baru untuk semua akun demo
$passwordBaru = password_hash('123456', PASSWORD_DEFAULT);

// Daftar username
$users = ['owner', 'admin', 'kasir1'];

foreach ($users as $username) {

    $stmt = mysqli_prepare(
        $conn,
        "UPDATE users SET password = ? WHERE username = ?"
    );

    mysqli_stmt_bind_param($stmt, "ss", $passwordBaru, $username);
    mysqli_stmt_execute($stmt);
}

echo "Berhasil! Password semua akun sudah diubah menjadi 123456.";
?>
