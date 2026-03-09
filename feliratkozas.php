<?php
include 'db.php'; // Kapcsolódunk az adatbázishoz

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Adat tisztítása és ellenőrzése
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Hiba: Érvénytelen e-mail cím!");
    }

    // 2. SQL Injection elleni védelem (Prepared Statement)
    $stmt = $conn->prepare("INSERT INTO feliratkozok (email) VALUES (?)");
    $stmt->bind_param("s", $email);

    if ($stmt->execute()) {
        // Sikeres mentés után visszadobjuk a főoldalra egy üzenettel
        header("Location: index.php?status=siker");
    } else {
        // Ha már létezik az e-mail (a UNIQUE kulcs miatt)
        if ($conn->errno == 1062) {
            header("Location: index.php?status=mar_letezik");
        } else {
            echo "Hiba történt a mentés során: " . $conn->error;
        }
    }

    $stmt->close();
    $conn->close();
}
?>