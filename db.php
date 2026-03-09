<?php
$servername = "fdbXXX.awardspace.net"; 

// A felhasználóneved (Ez jó)
$username = "felhasznalonev"; 

// A jelszavad (Ez is jó)
$password = "JELSZO_HELYE"; 

// ITT VOLT A HIBA: Az adatbázis neve elé is KELL a számsor!
// Az AwardSpace-en valószínűleg ez a teljes név:
$dbname = "adatbazis_neve"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Kapcsolódási hiba: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>