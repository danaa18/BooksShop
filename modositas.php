<?php
session_start();

// 1. Biztonsági ellenőrzés - Csak admin jöhet be
if (!isset($_SESSION['admin_be'])) {
    header("Location: admin_bejelentkezes.php");
    exit();
}

// 2. Adatbázis kapcsolat
include 'db.php';


// 3. ID ellenőrzése - Ha nincs a linkben, hibaüzenetet adunk
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Hiba: Nem érkezett azonosító (ID) a szerkesztéshez! <a href='admin.php'>Vissza az adminra</a>");
}

$id = intval($_GET['id']);

// 4. Adatok lekérése az űrlap feltöltéséhez
$res = $conn->query("SELECT * FROM konyvek WHERE id = $id");
$konyv = $res->fetch_assoc();

if (!$konyv) {
    die("Hiba: A keresett könyv (ID: $id) nem található az adatbázisban! <a href='admin.php'>Vissza</a>");
}

// 5. MENTÉS LOGIKA (Ha megnyomták a gombot)
if (isset($_POST['frissites'])) {
    $cim = $_POST['cim'];
    $szerzo = $_POST['szerzo'];
    $ar = $_POST['ar'];
    $keszlet = $_POST['keszlet'];
    $kiemelt = $_POST['kiemelt_statusz'];
    $kep_neve = $konyv['kep_url']; // Alapértelmezett a régi kép

    // Új kép feltöltése, ha van
    if (!empty($_FILES['kep']['name'])) {
        $kep_neve = $_FILES['kep']['name'];
        move_uploaded_file($_FILES['kep']['tmp_name'], "img/" . $kep_neve);
    }

    // UPDATE folyamat
    $stmt = $conn->prepare("UPDATE konyvek SET cim=?, szerzo=?, ar=?, kep_url=?, kiemelt_statusz=?, keszlet=? WHERE id=?");
    $stmt->bind_param("ssissii", $cim, $szerzo, $ar, $kep_neve, $kiemelt, $keszlet, $id);
    
    if ($stmt->execute()) {
        header("Location: admin.php");
        exit();
    } else {
        echo "Hiba a mentés során: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Szerkesztés - <?= htmlspecialchars($konyv['cim']) ?></title>
    <link rel="stylesheet" href="stilus.css">
    <style>
        .edit-container { max-width: 600px; margin: 40px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .edit-container h2 { border-bottom: 2px solid #eee; padding-bottom: 10px; color: #2c3e50; }
        label { display: block; margin-top: 15px; font-weight: bold; color: #34495e; }
        input[type="text"], input[type="number"], select { width: 100%; padding: 12px; margin-top: 5px; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        .btn-save { background: #27ae60; color: white; border: none; padding: 15px; width: 100%; border-radius: 8px; font-weight: bold; cursor: pointer; margin-top: 25px; transition: 0.3s; }
        .btn-save:hover { background: #219150; }
        .preview-img { width: 100px; height: 140px; object-fit: cover; border-radius: 5px; margin-top: 10px; border: 1px solid #ddd; }
    </style>
</head>
<body>

<div class="edit-container">
    <h2>📝 Könyv módosítása</h2>
    <form action="" method="POST" enctype="multipart/form-data">
        <label>Könyv címe:</label>
        <input type="text" name="cim" value="<?= htmlspecialchars($konyv['cim']) ?>" required>

        <label>Szerző:</label>
        <input type="text" name="szerzo" value="<?= htmlspecialchars($konyv['szerzo']) ?>" required>

        <div style="display: flex; gap: 20px;">
            <div style="flex: 1;">
                <label>Ár (Ft):</label>
                <input type="number" name="ar" value="<?= $konyv['ar'] ?>" required>
            </div>
            <div style="flex: 1;">
                <label>Készlet (db):</label>
                <input type="number" name="keszlet" value="<?= $konyv['keszlet'] ?>" required>
            </div>
        </div>

        <label>Kiemelt státusz:</label>
        <select name="kiemelt_statusz">
            <option value="">Nincs kiemelve</option>
            <option value="honap" <?= ($konyv['kiemelt_statusz'] == 'honap') ? 'selected' : '' ?>>Hónap könyve</option>
            <option value="akcio" <?= ($konyv['kiemelt_statusz'] == 'akcio') ? 'selected' : '' ?>>Kiemelt akció</option>
        </select>

        <label>Borítókép:</label>
        <div style="display: flex; gap: 20px; align-items: center;">
            <img src="img/<?= $konyv['kep_url'] ?>" class="preview-img">
            <div style="flex: 1;">
                <small>Új kép feltöltése (opcionális):</small>
                <input type="file" name="kep" accept="image/*">
            </div>
        </div>

        <button type="submit" name="frissites" class="btn-save">💾 MÓDOSÍTÁSOK MENTÉSE</button>
        <a href="admin.php" style="display:block; text-align:center; margin-top:15px; color:#7f8c8d; text-decoration:none;">⬅️ Mégse</a>
    </form>
</div>

</body>
</html>