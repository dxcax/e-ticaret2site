<?php
session_start();
require_once 'db.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Güvenliksiz Arama</title>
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
        <a href="unsecurearama.php" class="active">SQLi & XSS (Açık)</a>
        <a href="securearama.php">SQLi & XSS (Kapalı)</a>
        <a href="unsecurelogin.php">SQLi Login (Açık)</a>
        <a href="securelogin.php">SQLi Login (Kapalı)</a>
    </div>

    <div class="contact-container" style="max-width: 800px;">
        <h1>Ürün Ara (Güvenliksiz)</h1>
        <form method="GET" action="unsecurearama.php" class="contact-form">
            <div class="form-group">
                <input type="text" name="q" placeholder="Aranacak ürün..." required>
            </div>
            <button type="submit" class="submit-btn">Ara</button>
        </form>

        <?php
        if (isset($_GET['q'])) {
            $q = $_GET['q'];

            // arama terimini filtresiz ekrana yaz
            echo "<p>Arama sonuçları: <strong>" . $q . "</strong></p>";

            // filtresiz sql sorgusu
            $sql    = "SELECT * FROM products WHERE name LIKE '%$q%'";
            $result = $mysqli->query($sql);

            if ($result && $result->num_rows > 0) {
                echo "<ul>";
                while ($row = $result->fetch_assoc()) {
                    echo "<li>" . $row['name'] . " - " . $row['description'] . "</li>";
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
