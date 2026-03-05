<?php
session_start();
include 'db.php';


// Ellenőrizzük, hogy érkeztek-e adatok és nem üres-e a kosár
if (isset($_POST['vasarlo_neve']) && !empty($_SESSION['kosar'])) {
    $nev = $_POST['vasarlo_neve'];
    $email = $_POST['email'];
    $mod = $_POST['szallitas'];
    
    // Szállítási cél meghatározása a választott mód alapján
    if ($mod == 'foxpost') {
        $celpont = $_POST['foxpost_id'];
    } elseif ($mod == 'szemelyes') {
        $celpont = "Személyes átvétel a BookShop mintaboltban (Budapest, Deák tér)";
    } else {
        // Házhozszállítás esetén: Város + Utca
        $celpont = $_POST['varos'] . ", " . $_POST['utca'];
    }

    // Végösszeg újraszámolása a biztonság kedvéért (szerver oldalon)
    $vegosszeg = 0;
    foreach ($_SESSION['kosar'] as $id => $db) {
        $res = $conn->query("SELECT ar FROM konyvek WHERE id = $id");
        if ($konyv = $res->fetch_assoc()) {
            $vegosszeg += $konyv['ar'] * $db;
        }
    }

    // Mentés az adatbázisba (Prepared Statement a biztonságért)
    $stmt = $conn->prepare("INSERT INTO rendelesek (vasarlo_neve, email, szallitasi_mod, cim_vagy_automata, vegosszeg) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $nev, $email, $mod, $celpont, $vegosszeg);
    
    if ($stmt->execute()) {
        // SIKER! Most már kiüríthetjük a kosarat
        unset($_SESSION['kosar']);
        $siker = true;
    } else {
        $hiba = "Adatbázis hiba: " . $conn->error;
    }
} else {
    // Ha valaki direktben hívná meg az oldalt adatok nélkül
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Köszönjük a vásárlást! - BookShop</title>
    <link rel="stylesheet" href="stilus.css">
    <style>
        body { text-align: center; padding-top: 80px; font-family: 'Segoe UI', sans-serif; }
        .visszaigazolo-kartya {
            display: inline-block;
            background: rgba(255, 255, 255, 0.95);
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 15px 45px rgba(0,0,0,0.2);
            backdrop-filter: blur(10px);
            max-width: 600px;
            border-top: 8px solid #27ae60;
        }
        .pipa-ikon { font-size: 70px; color: #27ae60; margin-bottom: 20px; }
        h1 { color: #2c3e50; margin: 0 0 15px 0; }
        .reszletek { background: #f8f9fa; padding: 20px; border-radius: 10px; text-align: left; margin: 25px 0; }
        .reszletek p { margin: 8px 0; font-size: 15px; border-bottom: 1px solid #eee; padding-bottom: 5px; }
        .vissza-gomb {
            display: inline-block;
            background: #2c3e50;
            color: white;
            padding: 15px 35px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: bold;
            transition: 0.3s;
        }
        .vissza-gomb:hover { background: #34495e; transform: translateY(-3px); }
    </style>
</head>
<body>

<div class="visszaigazolo-kartya">
    <?php if (isset($siker)): ?>
        <div class="pipa-ikon">✔</div>
        <h1>Köszönjük, <?= htmlspecialchars($nev) ?>!</h1>
        <p>A rendelésedet sikeresen rögzítettük rendszerünkben.</p>

        <div class="reszletek">
            <p><strong>Rendelés állapota:</strong> Feldolgozás alatt</p>
            
            <p><strong>Szállítási mód:</strong> 
                <?php 
                    if ($mod == 'hazhoz') echo "Házhozszállítás";
                    elseif ($mod == 'foxpost') echo "Foxpost automata";
                    elseif ($mod == 'szemelyes') echo "Személyes átvétel";
                    else echo ucfirst($mod); 
                ?>
            </p>

            <p><strong>Átvételi hely:</strong> <?= htmlspecialchars($celpont) ?></p>
            <p><strong>Fizetendő összeg:</strong> <span style="color:#27ae60; font-weight:bold;"><?= number_format($vegosszeg, 0, '', ' ') ?> Ft</span></p>
        </div>

        <p style="color: #7f8c8d; font-size: 0.9em;">Visszaigazoló e-mailt küldtünk a(z) <strong><?= htmlspecialchars($email) ?></strong> címre.</p>
        <a href="index.php" class="vissza-gomb">Vissza a kezdőlapra</a>

    <?php else: ?>
        <h1 style="color:#e74c3c;">Hoppá!</h1>
        <p>Sajnos hiba történt a rendelés mentése közben.</p>
        <p><?= isset($hiba) ? $hiba : "Ismeretlen hiba lépett fel." ?></p>
        <a href="penztar.php" class="vissza-gomb" style="background:#e74c3c;">Vissza a pénztárhoz</a>
    <?php endif; ?>
</div>

</body>
</html>