<?php
session_start();
if (!isset($_SESSION['admin_be'])) {
    header("Location: admin_bejelentkezes.php");
    exit();
}

// JAVÍTOTT KAPCSOLÓDÁS: üres jelszóval
include 'db.php';


// MENTÉSI LOGIKA
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['mentes'])) {
    $cim = $_POST['cim'];
    $szerzo = $_POST['szerzo'];
    $kiado = $_POST['kiado'];
    $kiadas_eve = $_POST['kiadas_eve'];
    $isbn = $_POST['isbn'];
    $arukod = $_POST['arukod'];
    $fordito = $_POST['fordito'];
    $nyelv = $_POST['nyelv'];
    $oldalszam = intval($_POST['oldalszam']);
    $suly = intval($_POST['suly']);
    $ar = intval($_POST['ar']);
    $keszlet = intval($_POST['keszlet']);
    $kiemelt = $_POST['kiemelt_statusz'];

    // Kép feltöltése
    $kep_neve = $_FILES['kep']['name'];
    if (!empty($kep_neve)) {
        move_uploaded_file($_FILES['kep']['tmp_name'], "img/" . $kep_neve);
    }

    $sql = "INSERT INTO konyvek (cim, szerzo, kiado, kiadas_eve, isbn, arukod, fordito, nyelv, oldalszam, suly, ar, keszlet, kep_url, kiemelt_statusz) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssissssiiiiss", $cim, $szerzo, $kiado, $kiadas_eve, $isbn, $arukod, $fordito, $nyelv, $oldalszam, $suly, $ar, $keszlet, $kep_neve, $kiemelt);
    
    if ($stmt->execute()) {
        header("Location: admin.php");
        exit();
    } else {
        $hiba = "Hiba a mentésnél: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Új könyv hozzáadása</title>
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; padding: 20px; }
        .admin-container { max-width: 800px; margin: 30px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; }
        .csoport { margin-bottom: 10px; }
        .csoport label { display: block; font-weight: bold; margin-bottom: 5px; font-size: 14px; color: #34495e; }
        .admin-form input, .admin-form select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .mentes-gomb { width: 100%; padding: 15px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; margin-top: 20px; font-weight: bold; font-size: 16px; }
        .mentes-gomb:hover { background: #218838; }
        .back-link { display: block; text-align: center; margin-top: 15px; color: #7f8c8d; text-decoration: none; }
    </style>
</head>
<body>

<div class="admin-container">
    <h2>📚 Új könyv hozzáadása</h2>
    <?php if(isset($hiba)) echo "<p style='color:red;'>$hiba</p>"; ?>
    
    <form action="hozzaadas.php" method="POST" enctype="multipart/form-data" class="admin-form">
        <div class="form-grid">
            <div class="csoport">
                <label>Könyv címe</label>
                <input type="text" name="cim" required>
            </div>
            <div class="csoport">
                <label>Szerző</label>
                <input type="text" name="szerzo" required>
            </div>
            <div class="csoport">
                <label>Kiadó</label>
                <input type="text" name="kiado">
            </div>
            <div class="csoport">
                <label>Kiadás éve</label>
                <input type="number" name="kiadas_eve">
            </div>
            <div class="csoport">
                <label>ISBN kód</label>
                <input type="text" name="isbn">
            </div>
            <div class="csoport">
                <label>Árukód</label>
                <input type="text" name="arukod">
            </div>
            <div class="csoport">
                <label>Ár (Ft)</label>
                <input type="number" name="ar" required>
            </div>
            <div class="csoport">
                <label>Készlet (db)</label>
                <input type="number" name="keszlet" value="1" required>
            </div>
            <div class="csoport">
                <label>Kiemelt státusz</label>
                <select name="kiemelt_statusz">
                    <option value="">Nincs kiemelve</option>
                    <option value="honap">Hónap könyve</option>
                    <option value="akcio">Kiemelt akció</option>
                </select>
            </div>
            <div class="csoport">
                <label>Borítókép</label>
                <input type="file" name="kep" required>
            </div>
            <div class="csoport">
                <label>Fordító</label>
                <input type="text" name="fordito">
            </div>
            <div class="csoport">
                <label>Nyelv</label>
                <input type="text" name="nyelv" value="Magyar">
            </div>
            <div class="csoport">
                <label>Oldalszám</label>
                <input type="number" name="oldalszam">
            </div>
            <div class="csoport">
                <label>Súly (gramm)</label>
                <input type="number" name="suly">
            </div>
        </div>
        <button type="submit" name="mentes" class="mentes-gomb">📚 Könyv mentése az adatbázisba</button>
        <a href="admin.php" class="back-link">Vissza az admin felületre</a>
    </form>
</div>

</body>
</html>