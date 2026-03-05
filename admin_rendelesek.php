<?php
session_start();

// 1. Biztonsági ellenőrzés
if (!isset($_SESSION['admin_be'])) {
    header("Location: admin_bejelentkezes.php");
    exit();
}

// 2. ADATBÁZIS KAPCSOLAT LÉTREHOZÁSA (Ez hiányzott!)
include 'db.php';


// 3. Törlés kezelése
if (isset($_GET['torles_rendeles'])) {
    $id = intval($_GET['torles_rendeles']);
    $conn->query("DELETE FROM rendelesek WHERE id = $id");
    header("Location: admin_rendelesek.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Admin - Rendelések</title>
    <link rel="stylesheet" href="stilus.css">
    <style>
        body { background: #f4f7f6 !important; padding: 20px; font-family: 'Segoe UI', sans-serif; }
        .admin-container { 
            background: rgba(255, 255, 255, 0.98); padding: 35px; border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.15); max-width: 1200px; margin: 20px auto;
        }
        h1 { color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 15px; }
        .admin-nav { margin-bottom: 30px; display: flex; gap: 12px; }
        .nav-btn { 
            text-decoration: none; padding: 12px 24px; background: #2c3e50; color: white; 
            border-radius: 8px; font-weight: bold; transition: 0.3s; display: flex; align-items: center;
        }
        .btn-rendelesek { background: #3498db; }
        .btn-hozzaadas { background: #27ae60; }
        .btn-kilepes { background: #e74c3c; margin-left: auto; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 10px; overflow: hidden; }
        th { background: #2c3e50; color: white; padding: 15px; text-align: left; text-transform: uppercase; font-size: 0.85em; }
        td { padding: 15px; border-bottom: 1px solid #eee; }
        .status-badge { background: #eee; padding: 5px 10px; border-radius: 15px; font-size: 0.8em; font-weight: bold; color: #555; }
        .osszeg { font-weight: bold; color: #27ae60; }
    </style>
</head>
<body>
<div class="admin-container">
    <h1>📦 Beérkezett Rendelések</h1>
    <div class="admin-nav">
        <a href="admin.php" class="nav-btn">📋 Könyvek listája</a>
        <a href="hozzaadas.php" class="nav-btn btn-hozzaadas">➕ Új könyv hozzáadása</a>
        <a href="admin_rendelesek.php" class="nav-btn btn-rendelesek">🛒 Rendelések megtekintése</a>
        <a href="index.php" class="nav-btn btn-kilepes">🏠 Vissza a boltba</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Vásárló / E-mail</th>
                <th>Mód</th>
                <th>Cím / Automata</th>
                <th>Összeg</th>
                <th>Művelet</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Most már létezik a $conn, így lefut a lekérdezés
            $res = $conn->query("SELECT * FROM rendelesek ORDER BY id DESC");
            if ($res && $res->num_rows > 0):
                while ($sor = $res->fetch_assoc()):
            ?>
            <tr>
                <td>#<?= $sor['id'] ?></td>
                <td><strong><?= htmlspecialchars($sor['vasarlo_neve']) ?></strong><br><small><?= htmlspecialchars($sor['email']) ?></small></td>
                <td><span class="status-badge"><?= htmlspecialchars($sor['szallitasi_mod']) ?></span></td>
                <td><small><?= htmlspecialchars($sor['cim_vagy_automata']) ?></small></td>
                <td class="osszeg"><?= number_format($sor['vegosszeg'], 0, '', ' ') ?> Ft</td>
                <td><a href="admin_rendelesek.php?torles_rendeles=<?= $sor['id'] ?>" style="color:#e74c3c; text-decoration:none; font-weight:bold;" onclick="return confirm('Törlöd?')">Törlés</a></td>
            </tr>
            <?php endwhile; else: ?>
            <tr><td colspan="6" style="text-align:center; padding: 40px;">Még nincs rendelés az adatbázisban.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
</body>
</html>