<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = htmlspecialchars($_POST['securename'],    ENT_QUOTES, 'UTF-8');
    $message = htmlspecialchars($_POST['securemessage'], ENT_QUOTES, 'UTF-8');

    // prepared statement ile kaydet
    $stmt = $pdo->prepare("INSERT INTO messages_kapali (sender_name, message) VALUES (:name, :message)");
    $stmt->execute(['name' => $name, 'message' => $message]);
}

// mesajlari cek
$stmt     = $pdo->query("SELECT * FROM messages_kapali ORDER BY sent_at DESC");
$messages = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Güvenli İletişim</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300&display=swap" rel="stylesheet">
</head>
<body>
  <div class="background-overlay"></div>
    <div class="navbar">
        <a href="anasayfa.html">Anasayfa</a>
        <a href="hakkimda.html">Hakkımda</a>
        <a href="unsecureiletisim.html">HTML Inj. & Stored XSS (Açık)</a>
        <a href="secureiletisim.html" class="active">HTML Inj. & Stored XSS (Kapalı)</a>
        <a href="unsecurearama.php">SQLi & Reflected XSS (Açık)</a>
        <a href="securearama.php">SQLi & Reflected XSS (Kapalı)</a>
        <a href="unsecurelogin.php">SQLi Login (Açık)</a>
        <a href="securelogin.php">SQLi Login (Kapalı)</a>
    </div>

    <div class="contact-container">
        <h1>Gelen Mesajlar (Güvenli)</h1>


        <?php if (count($messages) > 0): ?>
            <?php foreach ($messages as $row): ?>
                <div style="background:rgba(255,255,255,0.05); border:1px solid rgba(6,214,126,0.3);
                            border-radius:8px; padding:15px; margin-bottom:15px;">

                    <strong style="color:#06d67e;"><?= htmlspecialchars($row['sender_name'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <span style="color:#667788; font-size:11px; margin-left:10px;"><?= $row['sent_at'] ?></span>
                    <p style="color:#ccd6e0; margin-top:8px;"><?= htmlspecialchars($row['message'], ENT_QUOTES, 'UTF-8') ?></p>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color:#667788;">Henüz mesaj yok.</p>
        <?php endif; ?>

        <a href="secureiletisim.html" class="submit-btn" style="display:inline-block; margin-top:20px;">
            + Yeni Mesaj Gönder
        </a>
    </div>

    <script src="script.js"></script>
</body>
</html>