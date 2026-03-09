<?php
session_start();
include 'db.php';

// 1. Ellenőrizzük, hogy érkeztek-e adatok és nem üres-e a kosár
if (isset($_POST['vasarlo_neve']) && !empty($_SESSION['kosar'])) {
    $nev = $_POST['vasarlo_neve'];
    $email = $_POST['email'];
    $mod = $_POST['szallitas'];
    
    // Szállítási cél meghatározása
    if ($mod == 'foxpost') {
        $celpont = $_POST['foxpost_id'];
    } elseif ($mod == 'szemelyes') {
        $celpont = "Személyes átvétel a BookShop mintaboltban (Budapest, Deák tér)";
    } else {
        $celpont = $_POST['varos'] . ", " . $_POST['utca'];
    }

    // 2. Végösszeg újraszámolása (Szerver oldali biztonsági ellenőrzés)
    $vegosszeg = 0;
    foreach ($_SESSION['kosar'] as $id => $db) {
        $res = $conn->query("SELECT ar FROM konyvek WHERE id = $id");
        if ($konyv = $res->fetch_assoc()) {
            $vegosszeg += $konyv['ar'] * $db;
        }
    }

    // 3. Mentés az adatbázisba
    $stmt = $conn->prepare("INSERT INTO rendelesek (vasarlo_neve, email, szallitasi_mod, cim_vagy_automata, vegosszeg) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $nev, $email, $mod, $celpont, $vegosszeg);
    
    if ($stmt->execute()) {
        
        // --- 4. VISSZAIGAZOLÓ E-MAIL KÜLDÉSE ---
        $to = $email;
        $subject = "Köszönjük a rendelésed! - BookShop";
        
        $message = "
        <html>
        <head>
            <style>
                .email-container { font-family: 'Segoe UI', Arial, sans-serif; color: #333; max-width: 600px; margin: 0 auto; border: 1px solid #eee; border-radius: 10px; overflow: hidden; }
                .header { background: #2c3e50; color: white; padding: 20px; text-align: center; }
                .body { padding: 30px; }
                .highlight-box { background: #f9f9f9; border: 1px dashed #e44d26; padding: 20px; border-radius: 8px; text-align: center; margin: 20px 0; }
                .footer { background: #f1f1f1; padding: 15px; font-size: 12px; text-align: center; color: #777; }
                .price { color: #e44d26; font-size: 18px; font-weight: bold; }
            </style>
        </head>
        <body>
            <div class='email-container'>
                <div class='header'><h1>📚 BookShop</h1></div>
                <div class='body'>
                    <h2>Szia, " . htmlspecialchars($nev) . "!</h2>
                    <p>Örömmel értesítünk, hogy a rendelésedet sikeresen rögzítettük.</p>
                    
                    <div class='highlight-box'>
                        <h3 style='margin-top:0; color: #2c3e50;'>Köszönjük, hogy kipróbáltad az oldalt! 🚀</h3>
                        <p>Ez egy fejlesztői projekt bemutatója, és nagyra értékeljük a tesztelésedet.</p>
                    </div>

                    <p><strong>A rendelésed részletei:</strong></p>
                    <ul>
                        <li><strong>Fizetendő:</strong> <span class='price'>" . number_format($vegosszeg, 0, '', ' ') . " Ft</span></li>
                        <li><strong>Átvétel:</strong> " . htmlspecialchars($celpont) . "</li>
                    </ul>
                    <p>Hamarosan jelentkezünk a további részletekkel!</p>
                </div>
                <div class='footer'>BookShop Project - Budapest, Deák Ferenc tér 1.</div>
            </div>
        </body>
        </html>
        ";

        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= "From: BookShop <noreply@bookshop.hu>" . "\r\n";

        // E-mail küldése (hibaelnyomással, ha localhoston vagyunk)
        @mail($to, $subject, $message, $headers);

        // Kosár ürítése és siker flag
        unset($_SESSION['kosar']);
        $siker = true;
    } else {
        $hiba = "Adatbázis hiba: " . $conn->error;
    }
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Köszönjük a vásárlást! - BookShop</title>
    <style>
        body { text-align: center; padding: 50px 10px; font-family: 'Segoe UI', sans-serif; background: #f0f2f5; }
        .visszaigazolo-kartya {
            display: inline-block;
            background: white;
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 15px 45px rgba(0,0,0,0.1);
            max-width: 600px;
            width: 100%;
            border-top: 8px solid #27ae60;
        }
        .pipa-ikon { font-size: 70px; color: #27ae60; margin-bottom: 20px; }
        h1 { color: #2c3e50; margin-bottom: 15px; }
        .reszletek { background: #f8f9fa; padding: 20px; border-radius: 10px; text-align: left; margin: 25px 0; border-left: 4px solid #2c3e50; }
        .reszletek p { margin: 8px 0; border-bottom: 1px solid #eee; padding-bottom: 5px; }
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
        .vissza-gomb:hover { background: #e44d26; transform: translateY(-3px); }
    </style>
</head>
<body>

<div class="visszaigazolo-kartya">
    <?php if (isset($siker)): ?>
        <div class="pipa-ikon">✔</div>
        <h1>Köszönjük, <?= htmlspecialchars($nev) ?>!</h1>
        <p>A rendelésedet elmentettük és küldtünk egy visszaigazoló e-mailt.</p>

        <div class="reszletek">
            <p><strong>Összeg:</strong> <?= number_format($vegosszeg, 0, '', ' ') ?> Ft</p>
            <p><strong>Átvétel:</strong> <?= htmlspecialchars($celpont) ?></p>
            <p><strong>E-mail:</strong> <?= htmlspecialchars($email) ?></p>
        </div>

        <p style="color: #666; font-style: italic; margin-bottom: 25px;">Köszönjük, hogy kipróbáltad az oldalt!</p>
        <a href="index.php" class="vissza-gomb">Vissza a kezdőlapra</a>

    <?php else: ?>
        <h1 style="color:#e74c3c;">Hiba történt!</h1>
        <p><?= $hiba ?></p>
        <a href="penztar.php" class="vissza-gomb">Vissza a pénztárhoz</a>
    <?php endif; ?>
</div>

</body>
</html>