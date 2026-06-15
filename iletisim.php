<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = $_POST['name'];
    $message = $_POST['message'];

    // sql syntax hatasi olmamasi icin escape et (xss icin encode etmiyoruz)
    $sql_name    = $mysqli->real_escape_string($name);
    $sql_message = $mysqli->real_escape_string($message);

    $mysqli->query("INSERT INTO messages_acik (sender_name, message) VALUES ('$sql_name', '$sql_message')");
}

// tum mesajlari cek
$result = $mysqli->query("SELECT * FROM messages_acik ORDER BY sent_at DESC");
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Güvenliksiz İletişim</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300&display=swap" rel="stylesheet">
</head>
<body>
  <div class="background-overlay"></div>
    <div class="navbar">
        <a href="anasayfa.html">Anasayfa</a>
        <a href="hakkimda.html">Hakkımda</a>
        <a href="unsecureiletisim.html" class="active">HTML Inj. & Stored XSS (Açık)</a>
        <a href="secureiletisim.html">HTML Inj. & Stored XSS (Kapalı)</a>
        <a href="unsecurearama.php">SQLi & Reflected XSS (Açık)</a>
        <a href="securearama.php">SQLi & Reflected XSS (Kapalı)</a>
        <a href="unsecurelogin.php">SQLi Login (Açık)</a>
        <a href="securelogin.php">SQLi Login (Kapalı)</a>
    </div>

    <div class="contact-container">
        <h1>Gelen Mesajlar (Güvenliksiz)</h1>


        <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,77,109,0.3);
                            border-radius:8px; padding:15px; margin-bottom:15px;">

                    <strong style="color:#ff4d6d;"><?= $row['sender_name'] ?></strong>
                    <span style="color:#667788; font-size:11px; margin-left:10px;"><?= $row['sent_at'] ?></span>
                    <p style="color:#ccd6e0; margin-top:8px;"><?= $row['message'] ?></p>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="color:#667788;">Henüz mesaj yok.</p>
        <?php endif; ?>

        <a href="unsecureiletisim.html" class="submit-btn" style="display:inline-block; margin-top:20px;">
            + Yeni Mesaj Gönder
        </a>
    </div>

    <script src="script.js"></script>
</body>
</html>
