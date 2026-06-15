<?php
session_start();
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Güvenli Arama</title>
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
        <a href="securearama.php" class="active">SQLi & XSS (Kapalı)</a>
        <a href="unsecurelogin.php">SQLi Login (Açık)</a>
        <a href="securelogin.php">SQLi Login (Kapalı)</a>
    </div>

    <div class="contact-container" style="max-width: 800px;">
        <h1>Ürün Ara (Güvenli)</h1>
        <form method="GET" action="securearama.php" class="contact-form">
            <div class="form-group">
                <input type="text" name="q" placeholder="Aranacak ürün..." required>
            </div>
            <button type="submit" class="submit-btn">Ara</button>
        </form>

        <?php
        if (isset($_GET['q'])) {
            // xss icin encode et
            $q = htmlspecialchars($_GET['q']);
            
            echo "<p>Arama sonuçları: <strong>" . $q . "</strong></p>";

            // prepared statement ile sorgu
            $stmt = $pdo->prepare("SELECT * FROM products WHERE name LIKE :q");
            $stmt->execute(['q' => '%' . $_GET['q'] . '%']);
            $results = $stmt->fetchAll();

            if (count($results) > 0) {
                echo "<ul>";
                foreach ($results as $row) {
                    echo "<li>" . htmlspecialchars($row['name']) . " - " . htmlspecialchars($row['description']) . "</li>";
                }
                echo "</ul>";
            } else {
                echo "<p>Ürün bulunamadı.</p>";
            }
        }
        ?>
    </div>
</body>
</html>
