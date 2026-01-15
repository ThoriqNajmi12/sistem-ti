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
    <title>Layanan Infrastruktur TI</title>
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
            <span>Infrastruktur TI</span>
        </div>

        <!-- JUDUL -->
        <h1 class="detail-title">Infrastruktur TI</h1>

        <!-- DESKRIPSI -->
        <p class="detail-desc">
            Tujuan utama infrastruktur TI adalah mendukung operasional bisnis secara efisien, 
            meningkatkan produktivitas, mendorong inovasi, dan memastikan keamanan data, 
            dengan menyediakan fondasi teknologi (perangkat keras, lunak, jaringan) 
            yang andal agar informasi dapat diakses, dikelola, dan disebarkan dengan lancar, 
            memungkinkan pengambilan keputusan real-time, kolaborasi, serta daya saing di era digital
        </p>

        <!-- FITUR -->
        <h3>Ruang Lingkup Layanan</h3>
        <ul class="detail-list">
            <li>Layanan Video Conference</li>
            <li>Layanan Permohonan Subdomain</li>
            <li>Layanan Akses VPN</li>
            <li>Buka Port dan Akses Internet</li>
            <li>Pengecekan Berkala</li>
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
