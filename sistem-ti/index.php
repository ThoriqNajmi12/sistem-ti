<?php
include 'config.php';

$captcha = substr(str_shuffle("ABCDEFGHJKLMNPQRSTUVWXYZ23456789"), 0, 5);
$_SESSION['captcha'] = $captcha;
if (isset($_SESSION['login'])) {
    header("Location: landing.php");
    if (isset($_GET['error'])): ?>
    <div class="error">
        <?php if ($_GET['error'] === 'captcha'): ?>
            Kode captcha salah
        <?php else: ?>
            NIP atau Kata Sandi salah
        <?php endif; ?>
    </div>
<?php endif;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Pengelolaan Layanan TI</title>
    <link rel="stylesheet" href="login.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

<main class="login-wrapper">
    <div class="login-card">

        <img src="images/logo-kkp.png" class="logo" alt="Logo KKP">

        <!-- ERROR MESSAGE -->
        <?php if (isset($_GET['error'])): ?>
            <div class="error">
                NIP atau Kata Sandi salah
            </div>
        <?php endif; ?>

        <form class="login-form" method="POST" action="login_process.php">

            <label>
                <span>NIP/Email</span>
                <input type="text" name="nip" required>
            </label>

            <label>
                <span>Kata Sandi</span>
                <div class="password-wrapper">
                <input type="password" name="password" id="password" required>
                <span class="toggle-password" onclick="togglePassword()">👁️</span>
            </div>
            </label>


            <div class="captcha-row">
                <input type="text" name="captcha_input" placeholder="Kode acak" required>
                <div class="captcha-box"><?= $_SESSION['captcha']; ?></div>
            </div>


            <label class="checkbox">
                <input type="checkbox" required>
                Saya menyetujui Ketentuan Penggunaan dan Ketentuan Layanan BSrE
            </label>

            <button class="btn-login" type="submit">Masuk</button>
        </form>

        <div class="support">
            <p class="support-title">Service Desk Collaboration Office</p>
            <div class="support-row">
                <span>📅 Senin - Jumat 08.00–17.00</span>
                <span>📱 0822-1159-3987</span>
            </div>
        </div>

    </div>
</main>
</body>
<script>
function togglePassword() {
    const pwd = document.getElementById("password");
    pwd.type = pwd.type === "password" ? "text" : "password";
}
</script>
</html>