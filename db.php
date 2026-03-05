<?php
// AwardSpace adatbázis kapcsolódási adatok
$host = "fdb1032.awardspace.net"; // Ezt ellenőrizd a MySQL Databases menüben a 'Host' oszlopban!
$user = "4740542_konyvesbolt";   // Az AwardSpace-től kapott felhasználónév
$pass = "Stelmosfire69";        // Amit az adatbázis létrehozásakor megadtál
$db   = "4740542_konyvesbolt";   // Az adatbázis neve

$conn = new mysqli($host, $user, $pass, $db);

// Ékezetes betűk támogatása
$conn->set_charset("utf8mb4");

// Hibaellenőrzés
if ($conn->connect_error) {
    die("Kapcsolódási hiba: " . $conn->connect_error);
}
?>