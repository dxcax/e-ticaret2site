<?php
session_start();

// maksimum giris denemesi
$max_attempts = 5;
$wait_time    = 600;

if (!isset($_SESSION['fail_count'])) {
    $_SESSION['fail_count'] = 0;
}
if (!isset($_SESSION['lockout_time'])) {
    $_SESSION['lockout_time'] = 0;
}



// giris durumu
$bekleme_mesaji = "";
$form_pasif     = false;
$mesaj          = "";

if ($_SESSION['fail_count'] >= $max_attempts) {
    if ($_SESSION['lockout_time'] === 0) {
        $_SESSION['lockout_time'] = time();
    }
    $kalan_sure = time() - $_SESSION['lockout_time'];
    if ($kalan_sure < $wait_time) {
        $bekle = $wait_time - $kalan_sure;
        $bekleme_mesaji = "Çok fazla hatalı giriş yaptınız. Lütfen $bekle saniye sonra tekrar deneyin.";
        $form_pasif = true;
    } else {
        $_SESSION['fail_count'] = 0;
        $_SESSION['lockout_time'] = 0;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && !$form_pasif) {
    $username = htmlspecialchars($_POST['username']);
    $password = $_POST['password'];

    require_once 'db.php';
    // prepared statements ile sorgu
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = :username AND password = :password");
        $stmt->execute(['username' => $username, 'password' => $password]);
        $user = $stmt->fetch();

        if ($user) {
            session_regenerate_id(true);
            $_SESSION['loggedin'] = true;
            $_SESSION['username'] = $user['username'];
            $_SESSION['fail_count'] = 0;
            $_SESSION['lockout_time'] = 0;
            header("Location: dashboard.php");
            exit();
        } else {
            $_SESSION['fail_count']++;
            if ($_SESSION['fail_count'] >= $max_attempts) {
                $_SESSION['lockout_time'] = time();
            }
            $mesaj = "<p style='color:red;'>Kullanıcı adı veya şifre hatalı!</p>";
        }
}

?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Güvenli Giriş</title>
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
        <a href="securelogin.php" class="active">SQLi Login (Kapalı)</a>
    </div>

    <div class="contact-container">
        <h1>Güvenli Giriş</h1>

        <?= $mesaj ?>
        <?php if ($bekleme_mesaji): ?>
            <p style="color:red; margin-top: 10px;"><?= htmlspecialchars($bekleme_mesaji) ?></p>
        <?php endif; ?>

        <form method="POST" class="contact-form">
            <div class="form-group">
                <label>Kullanıcı Adı</label>
                <input type="text" name="username" required <?= $form_pasif ? 'disabled' : '' ?>>
            </div>
            <div class="form-group">
                <label>Şifre</label>
                <input type="password" name="password" required <?= $form_pasif ? 'disabled' : '' ?>>
            </div>

            <button class="submit-btn" type="submit" <?= $form_pasif ? 'disabled' : '' ?>>Giriş Yap</button>
        </form>
    </div>
</body>
</html>
