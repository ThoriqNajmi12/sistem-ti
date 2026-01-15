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
    <title>Beranda - Sistem Pengelolaan Layanan TI</title>
    <link rel="stylesheet" href="landing.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

<!-- HEADER -->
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
            <a href="#" class="nav-link active">Home</a>
            <a href="#layanan" class="nav-link">Layanan</a>
            <a href="#kontak" class="nav-link">Kontak</a>
            <a href="logout.php" class="nav-link logout">Logout</a>
        </nav>
    </div>
</header>

<!-- HERO (FULL IMAGE) -->
<main class="hero">
    <img src="images/hero-image.png" alt="Ilustrasi Infrastruktur TI" class="hero-image">
</main>

<!-- LAYANAN -->
<section id="layanan" class="services">
    <h2 class="section-title">Layanan</h2>

        <a href="layanan_keamanan.php" class="service-card">
            <div class="service-icon">🛡️</div>
            <h3>Keamanan Sistem</h3>
            <p>Pengelolaan dan pemantauan keamanan sistem informasi dan jaringan.</p>
        </a>


        <a href="layanan_infrastruktur.php" class="service-card">
            <div class="service-icon">🖥️</div>
            <h3>Infrastruktur TI</h3>
            <p>Layanan pengelolaan server, jaringan, dan infrastruktur teknologi informasi.</p>
        </div>
        </a>

        <a href="layanan_monitoring.php" class="service-card">
            <div class="service-card">
            <div class="service-icon">📊</div>
            <h3>Monitoring & Audit</h3>
            <p>Pemantauan performa sistem serta audit keamanan berkala.</p>
        </div>
        </a>


        <a href="layanan_akses.php" class="service-card">
            <div class="service-card">
            <div class="service-icon">🔐</div>
            <h3>Manajemen Akses</h3>
            <p>Pengelolaan hak akses pengguna dan autentikasi sistem.</p>
        </div>
        </a>

        <a href="layanan_cloud.php" class="service-card">
        <div class="service-card">
            <div class="service-icon">☁️</div>
            <h3>Cloud & Virtual Server</h3>
            <p>Penyediaan dan pengelolaan virtual server dan layanan berbasis cloud.</p>
        </div>
        </a>

        <a href="layanan_bantuan.php" class="service-card">
        <div class="service-card">
            <div class="service-icon">🧑‍💻</div>
            <h3>Bantuan Teknis</h3>
            <p>Layanan bantuan teknis terkait sistem dan infrastruktur TI.</p>
        </div>
        </a>
    </div>
</section>


<!-- FOOTER -->
<footer class="footer">
    © Copyright 2025, Kementerian Kelautan dan Perikanan Republik Indonesia
</footer>

</body>
</html>