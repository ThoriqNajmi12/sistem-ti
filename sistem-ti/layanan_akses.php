<?php
include 'config.php';
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Layanan Manajemen Akses</title>
    <link rel="stylesheet" href="landing.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

<!-- HEADER (SAMA DENGAN LANDING) -->
<header class="header">
    <div class="header-container">
        <div class="brand">
            <img src="images/logo-kkp.png" alt="Logo KKP" class="logo">
            <div class="brand-text">
                Sistem Pengelolaan Layanan Keamanan<br>
                & Infrastruktur Teknologi Informasi (TI)
            </div>
        </div>

        <nav class="nav">
            <a href="landing.php" class="nav-link">Home</a>
            <a href="landing.php#layanan" class="nav-link active">Layanan</a>
            <a href="#kontak" class="nav-link">Kontak</a>
            <a href="logout.php" class="nav-link logout">Logout</a>
        </nav>
    </div>
</header>

<!-- CONTENT -->
<main class="detail">
    <div class="detail-container">

        <!-- BREADCRUMB -->
        <div class="breadcrumb">
            <a href="landing.php">Home</a> ›
            <a href="landing.php#layanan">Layanan</a> ›
            <span>Manajemen Akses</span>
        </div>

        <!-- JUDUL -->
        <h1 class="detail-title">Manajemen Akses</h1>

        <!-- DESKRIPSI -->
        <p class="detail-desc">
            Tujuan utama manajemen akses adalah memastikan hanya pengguna yang 
            berwenang yang dapat mengakses data, sistem, dan sumber daya yang tepat, 
            untuk melindungi informasi sensitif, mengurangi risiko pelanggaran data, 
            meningkatkan kepatuhan regulasi, serta menyederhanakan operasional dan pengalaman 
            pengguna, melalui pemberian hak akses yang tepat berdasarkan peran dan kebijakan 
            keamanan organisasi.
        </p>

        <!-- FITUR -->
        <h3>Ruang Lingkup Layanan</h3>
        <ul class="detail-list">
            <li>Otentikasi  : Proses memverifikasi identitas pengguna. Ini memvalidasi bahwa seseorang (atau sesuatu) adalah seperti yang mereka klaim.</li>
            <li>Otorisasi   : Proses menentukan, setelah otentikasi berhasil, sumber daya mana yang dapat diakses oleh pengguna</li>
            <li>Kredensial  : Pengelolaan siklus hidup (pembuatan, distribusi, pembaruan, dan pencabutan) kredensial seperti kata sandi</li>
            <li>identitas   : Proses mengelola siklus hidup identitas digital pengguna (karyawan, pelanggan, mitra) dalam sistem organisasi.</li>
        </ul>

        <!-- CTA -->
        <div class="detail-action">
            <a href="#" class="btn-primary">Ajukan Permohonan Layanan</a>
        </div>

    </div>
</main>

<!-- FOOTER -->
<footer class="footer">
    © Copyright 2025, Kementerian Kelautan dan Perikanan Republik Indonesia
</footer>

</body>
</html>
