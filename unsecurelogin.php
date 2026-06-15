<?php
session_start();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Güvenliksiz Giriş</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300&display=swap" rel="stylesheet">
</head>
<body>
    <div class="background-overlay"></div>

    <div class="navbar">
        <a href="anasayfa.html">Anasayfa</a>
        <a href="hakkimda.html">Hakkımda</a>
        <a href="unsecureiletisim.html">HTML Inj. & XSS (Açık)</a>
        <a href="secureiletisim.html">HTML Inj. & XSS (Kapalı)</a>
        <a href="unsecurearama.php">SQLi & XSS (Açık)</a>
        <a href="securearama.php">SQLi & XSS (Kapalı)</a>
        <a href="unsecurelogin.php" class="active">SQLi Login (Açık)</a>
        <a href="securelogin.php">SQLi Login (Kapalı)</a>
    </div>

    <div class="contact-container">
        <h1>Güvenliksiz Giriş</h1>
        <!-- Hata mesajı gösterme alanı -->
        <?php if (isset($_SESSION['error'])): ?>
            <p style="color:red; margin-bottom:15px;"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></p>
        <?php endif; ?>
        <form method="POST" action="login.php" class="contact-form">
            <div class="form-group">
                <label for="username">Kullanıcı Adı</label>
                <input type="text" name="username" placeholder="Kullanıcı Adı" required>
            </div>
            <div class="form-group">
                <label for="password">Şifre</label>
                <input type="password" name="password" placeholder="Şifre" required>
            </div>
            <button type="submit" class="submit-btn">Giriş Yap</button>
        </form>
    </div>
</body>
</html>
