<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Kumpulan Tugas | Java Web Programming 2</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 35px 16px;
    font-family: Arial, sans-serif;
    background: #eaf2fb;
    color: #172b4d;
}

.container {
    max-width: 700px;
    margin: auto;
}

header {
    text-align: center;
    margin-bottom: 25px;
    background: #102b50;
    padding: 28px 15px;
    border-radius: 13px;
    color: white;
}

h1 {
    color: #ffffff;
    font-size: 29px;
    margin: 0 0 9px;
}

.subtitle {
    color: #c8ddf5;
    font-size: 12px;
}

.panel, .task-card {
    background: #ffffff;
    border: 1px solid #d2e0f0;
    border-radius: 11px;
    padding: 17px 15px;
    box-shadow: 0 3px 10px rgba(16,43,80,0.07);
}

h3 {
    color: #123d70;
    font-size: 15px;
    margin: 0 0 13px;
}

.profile-row {
    display: flex;
    gap: 12px;
    font-size: 12px;
    margin: 10px 0;
}

.profile-row strong {
    width: 95px;
    flex-shrink: 0;
    color: #102b50;
}

.profile-row span {
    color: #52677f;
}

.section-title {
    color: #102b50;
    font-size: 17px;
    margin: 25px 0 13px;
}

.task-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
}

.task-card {
    min-height: 130px;
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    transition: 0.3s;
}

.task-card:hover {
    transform: translateY(-4px);
    border-color: #438bd0;
    box-shadow: 0 5px 15px rgba(16,43,80,0.12);
}

.task-card h3 {
    margin-bottom: 12px;
}

.description {
    color: #52677f;
    font-size: 12px;
    line-height: 1.5;
    margin: 0 0 12px;
}

.task-link {
    display: inline-block;
    margin-top: auto;
    padding: 9px 13px;
    background: #174b82;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    font-size: 12px;
    transition: 0.3s;
}

.task-link:hover {
    background: #2679c8;
}

footer {
    text-align: center;
    color: #60758d;
    font-size: 11px;
    margin-top: 25px;
}

@media (max-width: 520px) {
    body {
        padding: 25px 12px;
    }

    h1 {
        font-size: 23px;
    }

    .task-grid {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<main class="container">

<header>
    <h1>JAVA WEB PROGRAMMING 2</h1>
    <div class="subtitle">
        Website Tugas Perkuliahan
    </div>
</header>

<section class="panel">
    <h3>Profil Mahasiswa</h3>

    <div class="profile-row">
        <strong>Nama</strong>
        <span>JANUARIUS VESTRAN WUDU</span>
    </div>

    <div class="profile-row">
        <strong>NPM</strong>
        <span>2024804113</span>
    </div>

    <div class="profile-row">
        <strong>Kelas</strong>
        <span>Sistem Informasi 5A</span>
    </div>

    <div class="profile-row">
        <strong>Mata Kuliah</strong>
        <span>Pemrograman Berbasis Web 2</span>
    </div>
</section>

<h2 class="section-title">Daftar Tugas</h2>

<section class="task-grid">

<article class="task-card">
<h3>Pertemuan 3</h3>
<p class="description">Halaman untuk tugas pertemuan 4.</p>
<a class="task-link" href="pertemuan3/index.php">Lihat Tugas →</a>
</article>

<article class="task-card">
<h3>Pertemuan 4</h3>
<p class="description">Halaman untuk tugas pertemuan 4.</p>
<a class="task-link" href="pertemuan4\tugas\tugas\index.php">Lihat Tugas →</a>
</article>

<article class="task-card">
<h3>Pertemuan 5</h3>
<p class="description">Halaman untuk tugas pertemuan 5.</p>
<a class="task-link" href="pertemaun5\tugas\index.php">Lihat Tugas →</a>
</article>

<article class="task-card">
<h3>Pertemuan 6</h3>
<p class="description">Halaman untuk tugas pertemuan 6.</p>
<a class="task-link" href="pertemuan6\tugas\index.php">Lihat Tugas →</a>
</article>

<article class="task-card">
<h3>Pertemuan 9</h3>
<p class="description">Halaman untuk tugas pertemuan 9.</p>
<a class="task-link" href="pertemuan9\tugas\index.php">Lihat Tugas →</a>
</article>


<article class="task-card">
<h3>Pertemuan 11</h3>
<p class="description">Halaman untuk tugas pertemuan 11.</p>
<a class="task-link" href="pertemuan11\index.php">Lihat Tugas →</a>
</article>

<article class="task-card">
<h3>Pertemuan 12</h3>
<p class="description">Halaman untuk tugas pertemuan 12.</p>
<a class="task-link" href="pertemuan12\tugas\index.php">Lihat Tugas →</a>
</article>

<article class="task-card">
<h3>Pertemuan 13</h3>
<p class="description">Halaman untuk tugas pertemuan 13.</p>
<a class="task-link" href="pertemuan13\index.php">Lihat Tugas →</a>
</article>

<article class="task-card">
<h3>Pertemuan 14</h3>
<p class="description">Halaman untuk tugas pertemuan 14.</p>
<a class="task-link" href="pertemuan14\kedai_kopi\menu.php">Lihat Tugas →</a>
</article>

<article class="task-card">
<h3>Pertemuan 15</h3>
<p class="description">Halaman untuk tugas pertemuan 15.</p>
<a class="task-link" href="pertemuan15\index.php">Lihat Tugas →</a>
</article>

<article class="task-card">
<h3>Pertemuan 16</h3>
<p class="description">Halaman untuk tugas pertemuan 16.</p>
<a class="task-link" href="tugas/pertemuan16.html">Lihat Tugas →</a>
</article>

</section>

<footer>
© 2026 Website Dokumentasi Tugas Perkuliahan
</footer>

</main>

</body>
</html>


coba rubah ke html