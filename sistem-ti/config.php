<?php
$conn = mysqli_connect("localhost", "root", "", "sistem_ti");
if (!$conn) {
    die("Koneksi database gagal");
}
session_start();