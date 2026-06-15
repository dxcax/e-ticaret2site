<?php
session_start();

// Eğer kullanıcı giriş yapmamışsa anasayfaya (veya login sayfasına) yönlendir
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: anasayfa.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Yönetim Paneli</title>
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
        <a href="unsecurelogin.php">SQLi Login (Açık)</a>
        <a href="securelogin.php">SQLi Login (Kapalı)</a>
        <a href="logout.php" style="color: #ff4c4c; font-weight: bold;">Çıkış Yap</a>
    </div>

    <div class="contact-container">
        <h1>Hoş Geldiniz, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
        <p>Başarıyla giriş yaptınız. Burası sadece giriş yapmış kullanıcıların görebileceği Yönetim Paneli (Dashboard) alanıdır.</p>
        <p>E-ticaret sistemindeki işlemlerinizi buradan yönetebilirsiniz.</p>
    </div>
</body>
</html>
