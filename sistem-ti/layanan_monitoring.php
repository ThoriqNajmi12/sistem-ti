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
    <title>Layanan Keamanan Sistem</title>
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
            <span>Monitoring & Audit</span>
        </div>

        <!-- JUDUL -->
        <h1 class="detail-title">Layanan Monitoring & Audit</h1>

        <!-- DESKRIPSI -->
        <p class="detail-desc">
            Tujuan monitoring adalah melacak kemajuan, mengidentifikasi masalah sejak dini, 
            memastikan kepatuhan terhadap prosedur, dan memberikan data untuk perbaikan berkelanjutan, 
            sementara tujuan audit adalah verifikasi independen dan objektif untuk menilai kebenaran, 
            kecermatan, efektivitas, dan kepatuhan terhadap standar, serta memberikan analisis dan saran 
            perbaikan yang lebih mendalam, terutama untuk integritas keuangan dan operasional. 
            Keduanya mendukung pengambilan keputusan manajemen dan peningkatan kinerja organisasi secara keseluruhan. 
        </p>

        <!-- FITUR -->
        <h3>Ruang Lingkup Layanan</h3>
        <ul class="detail-list">
            <li>Melacak kemajuan, mengidentifikasi penyimpangan, dan memberikan peringatan dini.</li>
            <li>Memantau data penjualan harian, tingkat produksi, atau penyelesaian tugas. </li>
            <li>Area spesifik seperti laporan keuangan, kepatuhan SOP, sistem IT, manajemen SDM, atau aspek hukum.</li>
            <li>Memberikan keyakinan (assurance) bahwa informasi akurat, proses efektif, dan kepatuhan terjaga, seringkali untuk periode waktu tertentu (misalnya, tahunan).</li>
            <li>Audit keamanan berkala</li>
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