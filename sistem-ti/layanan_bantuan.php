<?php
include 'config.php';
if (!isset($_SESSION['login'])) {
    header("Location: index.php");
    exit;
}
?>
<h2>Layanan Bantuan Teknis</h2>