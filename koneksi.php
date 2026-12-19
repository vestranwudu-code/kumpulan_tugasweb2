<?php
$host = "sql211.infinityfree.com";
$user = "if0_43486579";
$password = "CNJdgIas8X";
$database = "if0_43486579_webtran";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>