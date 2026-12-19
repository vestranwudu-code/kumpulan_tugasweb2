<?php
$koneksi = mysqli_connect(
    "sql211.infinityfree.com",
    "if0_43486579",
    "CNJdgIas8X",
    "if0_43486579_db_tugas_pertemuan4"
);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
