<?php
session_start();

// 1. Biztonsági ellenőrzés
if (!isset($_SESSION['admin_be'])) {
    header("Location: admin_bejelentkezes.php");
    exit();
}

// 2. Adatbázis kapcsolat
include 'db.php';


// 3. Törlés kezelése
if (isset($_GET['torles'])) {
    $id = intval($_GET['torles']);
    $conn->query("DELETE FROM konyvek WHERE id = $id");
    header("Location: admin.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Admin - Könyvek kezelése</title>
    <link rel="stylesheet" href="stilus.css">
    <style>
        body { background: #f4f7f6 !important; padding: 20px; font-family: 'Segoe UI', sans-serif; }
        .admin-container { 
            background: rgba(255, 255, 255, 0.98); padding: 35px; border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.15); max-width: 1300px; margin: 20px auto;
        }
        h1 { color: #2c3e50; margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 15px; }
        .admin-nav { margin-bottom: 30px; display: flex; gap: 12px; flex-wrap: wrap; }
        
        .nav-btn { 
            text-decoration: none; padding: 12px 24px; background: #2c3e50; color: white; 
            border-radius: 8px; font-weight: bold; transition: all 0.3s ease; display: flex; align-items: center;
        }
        .nav-btn:hover { background: #34495e; transform: translateY(-2px); }
        .btn-rendelesek { background: #3498db; }
        .btn-hozzaadas { background: #27ae60; }
        .btn-kilepes { background: #e74c3c; margin-left: auto; }
        
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 10px; overflow: hidden; }
        th { background: #f8f9fa; padding: 15px; text-align: left; border-bottom: 2px solid #dee2e6; color: #7f8c8d; text-transform: uppercase; font-size: 0.85em; }
        td { padding: 15px; border-bottom: 1px solid #eee; vertical-align: middle; }
        
        .borito-kicsi { width: 50px; height: 75px; object-fit: cover; border-radius: 4px; }
        
        .status-badge { font-size: 0.7em; padding: 3px 8px; border-radius: 4px; color: white; font-weight: bold; text-transform: uppercase; margin-left: 5px; vertical-align: middle; }
        .badge-honap { background: #3498db; }
        .badge-akcio { background: #e67e22; }

        .keszlet-badge { padding: 4px 10px; border-radius: 20px; font-weight: bold; font-size: 0.9em; }
        .kevés { background: #ffedeb; color: #e74c3c; }
        .sok { background: #f0fdf4; color: #27ae60; }

        .adat-csoport strong { display: block; color: #2c3e50; font-size: 1.1em; }
        .ar-ertek { font-weight: bold; color: #2c3e50; }
        
        .szerkesztes-link { color: #3498db; text-decoration: none; font-weight: bold; margin-right: 15px; padding: 8px 12px; border: 1px solid #3498db; border-radius: 5px; }
        .szerkesztes-link:hover { background: #3498db; color: white; }
        .torles-link { color: #e74c3c; text-decoration: none; font-weight: bold; padding: 8px 12px; border: 1px solid #e74c3c; border-radius: 5px; }
        .torles-link:hover { background: #e74c3c; color: white; }
    </style>
</head>
<body>
<div class="admin-container">
    <h1>🛠️ Bolt Kezelő Felület</h1>
    <div class="admin-nav">
        <a href="admin.php" class="nav-btn">📋 Könyvek listája</a>
        <a href="hozzaadas.php" class="nav-btn btn-hozzaadas">➕ Új könyv hozzáadása</a>
        <a href="admin_rendelesek.php" class="nav-btn btn-rendelesek">🛒 Rendelések megtekintése</a>
        <a href="index.php" class="nav-btn btn-kilepes">🏠 Vissza a boltba</a>
        </div>

    <h3>Aktuális készlet</h3>
    <table>
        <thead>
            <tr>
                <th>Borító</th>
                <th>Könyv adatai</th>
                <th>Kiadás</th>
                <th>Azonosítók</th>
                <th>Készlet</th> 
                <th>Ár</th>
                <th style="text-align: center;">Műveletek</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res = $conn->query("SELECT * FROM konyvek ORDER BY id DESC");
            while ($konyv = $res->fetch_assoc()):
                $keszlet_osztaly = ($konyv['keszlet'] <= 5) ? 'kevés' : 'sok';
            ?>
            <tr>
                <td><img src="img/<?= htmlspecialchars($konyv['kep_url']) ?>" class="borito-kicsi"></td>
                <td class="adat-csoport">
                    <strong>
                        <?= htmlspecialchars($konyv['cim']) ?>
                        <?php if($konyv['kiemelt_statusz'] == 'honap'): ?>
                            <span class="status-badge badge-honap">Hónap könyve</span>
                        <?php elseif($konyv['kiemelt_statusz'] == 'akcio'): ?>
                            <span class="status-badge badge-akcio">Kiemelt akció</span>
                        <?php endif; ?>
                    </strong>
                    <span><?= htmlspecialchars($konyv['szerzo']) ?></span>
                </td>
                <td><small><?= htmlspecialchars($konyv['kiado']) ?><br><?= htmlspecialchars($konyv['kiadas_eve']) ?></small></td>
                <td><small>ISBN: <?= htmlspecialchars($konyv['isbn']) ?><br>Kód: <?= htmlspecialchars($konyv['arukod']) ?></small></td>
                
                <td>
                    <span class="keszlet-badge <?= $keszlet_osztaly ?>">
                        <?= $konyv['keszlet'] ?> db
                    </span>
                </td>

                <td class="ar-ertek"><?= number_format($konyv['ar'], 0, '', ' ') ?> Ft</td>
                <td style="text-align: center; min-width: 200px;">
                    <a href="modositas.php?id=<?= $konyv['id'] ?>" class="szerkesztes-link">✏️ Szerkesztés</a>
                    <a href="admin.php?torles=<?= $konyv['id'] ?>" class="torles-link" onclick="return confirm('Biztosan törlöd?')">🗑️ Törlés</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>