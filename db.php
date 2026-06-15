<?php
$host   = 'localhost';
$dbname = 'eticaret';
$user   = 'root';
$pass   = '';

// mysqli baglantisi
$mysqli = new mysqli($host, $user, $pass, $dbname);
if ($mysqli->connect_error) {
    die("Baglanti hatasi: " . $mysqli->connect_error);
}

// pdo baglantisi
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Baglanti hatasi: " . $e->getMessage());
}
?>
