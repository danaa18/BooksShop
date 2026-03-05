<?php
session_start();
include 'db.php';


$vegosszeg = 0;
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="stilus.css">
    <title>Kosaram - BookShop</title>
    <style>
        
        body { font-family: 'Segoe UI', Arial, sans-serif; padding: 40px; background: #f9f9f9; color: #333; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
        th, td { padding: 15px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background: #eee; }
        .kep { width: 50px; border-radius: 3px; }
        .osszesen { font-size: 1.5em; text-align: right; margin-top: 20px; font-weight: bold; }
        
        /* Gombok közös stílusa */
        .gomb { padding: 12px 25px; text-decoration: none; border-radius: 6px; font-weight: bold; display: inline-block; transition: 0.3s; }
        
        /* Kék "Vissza" gomb stílusa */
        .vissza-gomb { background: #6c757d; color: white; }
        .vissza-gomb:hover { background: #5a6268; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        
        /* Zöld "Pénztár" gomb stílusa */
        .penztar-gomb { background: #28a745; color: white; }
        .penztar-gomb:hover { background: #218838; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        
        .torles { color: #dc3545; text-decoration: none; font-size: 0.9em; font-weight: bold; }
        .torles:hover { text-decoration: underline; }
    </style>
</head>
<body>

<h1>🛒 A kosarad tartalma</h1>

<?php if (empty($_SESSION['kosar'])): ?>
    <div style="background: white; padding: 30px; border-radius: 8px; text-align: center;">
        <p>A kosarad még üres.</p>
        <a href="index.php" class="gomb vissza-gomb">Irány vásárolni!</a>
    </div>
<?php else: ?>
    <table>
        <tr>
            <th>Borító</th>
            <th>Cím</th>
            <th>Egységár</th>
            <th>Darab</th>
            <th>Részösszeg</th>
            <th>Művelet</th>
        </tr>
        <?php 
        foreach ($_SESSION['kosar'] as $id => $db): 
            $res = $conn->query("SELECT * FROM konyvek WHERE id = $id");
            $konyv = $res->fetch_assoc();
            $reszosszeg = $konyv['ar'] * $db;
            $vegosszeg += $reszosszeg;
        ?>
        <tr>
            <td><img src="img/<?= $konyv['kep_url'] ?>" class="kep"></td>
            <td><strong><?= htmlspecialchars($konyv['cim']) ?></strong></td>
            <td><?= number_format($konyv['ar'], 0, '', ' ') ?> Ft</td>
            <td><?= $db ?> db</td>
            <td><?= number_format($reszosszeg, 0, '', ' ') ?> Ft</td>
            <td><a href="kosar_urites.php?id=<?= $id ?>" class="torles" onclick="return confirm('Törlöd a kosárból?')">Eltávolítás</a></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div class="osszesen">
        Végösszeg: <?= number_format($vegosszeg, 0, '', ' ') ?> Ft
    </div>

    <br><br>
    <div style="display: flex; justify-content: space-between;">
        <a href="index.php" class="gomb vissza-gomb">← Vásárlás folytatása</a>
        <a href="penztar.php" class="gomb penztar-gomb">Tovább a pénztárhoz →</a>
    </div>
<?php endif; ?>

</body>
</html>