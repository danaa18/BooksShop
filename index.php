<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookShop - Prémium Könyvesbolt</title>
    <link rel="stylesheet" href="stilus.css?v=<?= time(); ?>">
    <?php
    if(isset($_GET['status'])) {
        if($_GET['status'] == 'siker') {
            echo "<p style='color: #27ae60; background: #eafaf1; padding: 10px; border-radius: 5px; font-weight: bold; text-align: center;'>Köszönjük! Sikeresen feliratkoztál a hírlevélre.</p>";
        }
        if($_GET['status'] == 'mar_letezik') {
            echo "<p style='color: #e67e22; background: #fef5e7; padding: 10px; border-radius: 5px; font-weight: bold; text-align: center;'>Ezzel az e-mail címmel már feliratkoztál korábban!</p>";
        }
    }
    ?>
</head>
<body>

<div class="header">
    <div class="logo">
        <h1>📚 <a href="index.php">BookShop</a></h1>
    </div>
    
    <div class="nav-group">
        <a href="kosar.php" class="cart-btn">🛒 Kosár</a>
        <a href="admin.php" class="admin-btn">Admin</a>
    </div>
</div>

<div class="page-wrapper">
    
    <h2 class="row-title">Friss kínálatunk</h2>
    <div class="book-row">
        <?php
        $res = $conn->query("SELECT * FROM konyvek ORDER BY id DESC LIMIT 10");
        while ($k = $res->fetch_assoc()):
            $k_json = htmlspecialchars(json_encode($k), ENT_QUOTES, 'UTF-8');
        ?>
            <div class="konyv-kartya" onclick='megnyitModal(<?= $k_json ?>)'>
                <img src="img/<?= htmlspecialchars($k['kep_url']) ?>">
                <h4><?= htmlspecialchars($k['cim']) ?></h4>
                <p style="font-size: 0.85rem; color: #7f8c8d; margin: 5px 0;"><?= htmlspecialchars($k['szerzo']) ?></p>
                <span class="price"><?= number_format($k['ar'], 0, '', ' ') ?> Ft</span>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="marketing-grid">
        
        <div class="ad-box newsletter-box">
            <h3>Hírlevél</h3>
            <p>Értesülj az újdonságokról!</p>
            <form action="feliratkozas.php" method="POST">
                <input type="email" name="email" placeholder="pelda@email.com" required>
                <div style="margin: 10px 0; text-align: left;">
                    <label class="gdpr-label">
                        <input type="checkbox" name="gdpr" required>
                        <span>Elolvastam és elfogadom az <a href="#" style="color: #e44d26; text-decoration: none;">adatkezelési tájékoztatót</a>.</span>
                    </label>
                </div>
                <button type="submit" class="sub-btn">FELIRATKOZOM</button>
                <p class="newsletter-legal-text">
                    A feliratkozással hozzájárulsz, hogy az e-mail címedet hírlevélküldés céljából kezeljük. 
    Bármikor leiratkozhatsz a levél alján található linken vagy az ügyfélszolgálatunkon. 
    Az adataidat harmadik félnek nem adjuk át.
                </p>
            </form>
        </div>

        <?php
        $h_res = $conn->query("SELECT * FROM konyvek WHERE kiemelt_statusz = 'honap' LIMIT 1");
        if ($h = $h_res->fetch_assoc()):
            $h_json = htmlspecialchars(json_encode($h), ENT_QUOTES, 'UTF-8');
        ?>
        <div class="promo-box month-box">
            <small>HÓNAP KÖNYVE</small>
            <h4><?= htmlspecialchars($h['cim']) ?></h4>
            <img src="img/<?= htmlspecialchars($h['kep_url']) ?>" style="width: 100%; max-height: 150px; object-fit: contain; margin: 10px 0;">
            <button class="view-btn" onclick='megnyitModal(<?= $h_json ?>)'>MEGNÉZEM</button>
        </div>
        <?php endif; ?>

        <?php
        $a_res = $conn->query("SELECT * FROM konyvek WHERE kiemelt_statusz = 'akcio' LIMIT 1");
        if ($a = $a_res->fetch_assoc()):
            $a_json = htmlspecialchars(json_encode($a), ENT_QUOTES, 'UTF-8');
        ?>
        <div class="promo-box sale-box">
            <small>KIEMELT AKCIÓ</small>
            <h4><?= htmlspecialchars($a['cim']) ?></h4>
            <img src="img/<?= htmlspecialchars($a['kep_url']) ?>" style="width: 100%; max-height: 150px; object-fit: contain; margin: 10px 0;">
            <button class="view-btn" onclick='megnyitModal(<?= $a_json ?>)'>ÉRDEKEL</button>
        </div>
        <?php endif; ?>

        <div class="top-list-box">
            <h3 class="top-title">🏆 Top 5</h3>
            <?php
            $top = $conn->query("SELECT * FROM konyvek LIMIT 5");
            while($t = $top->fetch_assoc()):
                $t_json = htmlspecialchars(json_encode($t), ENT_QUOTES, 'UTF-8');
            ?>
                <div class="top-item" onclick='megnyitModal(<?= $t_json ?>)'>
                    <img src="img/<?= htmlspecialchars($t['kep_url']) ?>">
                    <div>
                        <p><?= htmlspecialchars($t['cim']) ?></p>
                        <span><?= number_format($t['ar'], 0, '', ' ') ?> Ft</span>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <h2 class="row-title">Népszerű válogatás</h2>
    <div class="book-row">
        <?php
        $res2 = $conn->query("SELECT * FROM konyvek ORDER BY RAND() LIMIT 10");
        while ($k2 = $res2->fetch_assoc()):
            $k2_json = htmlspecialchars(json_encode($k2), ENT_QUOTES, 'UTF-8');
        ?>
            <div class="konyv-kartya" onclick='megnyitModal(<?= $k2_json ?>)'>
                <img src="img/<?= htmlspecialchars($k2['kep_url']) ?>">
                <h4><?= htmlspecialchars($k2['cim']) ?></h4>
                <p style="font-size: 0.85rem; color: #7f8c8d; margin: 5px 0;"><?= htmlspecialchars($k2['szerzo']) ?></p>
                <span class="price"><?= number_format($k2['ar'], 0, '', ' ') ?> Ft</span>
            </div>
        <?php endwhile; ?>
    </div>

</div>

<div id="konyvModal" class="modal">
    <div class="modal-content">
        <span class="close-btn" onclick="bezárModal()">&times;</span>
        <div id="modal-adatok"></div>
    </div>
</div>

<script>
function megnyitModal(k) {
    const d = document.getElementById('modal-adatok');
    d.innerHTML = `
        <div class="modal-flex">
            <img src="img/${k.kep_url}" style="width: 100%; max-width: 250px; border-radius:10px; box-shadow:0 10px 20px rgba(0,0,0,0.1);">
            <div class="modal-info" style="flex: 1; min-width: 280px; text-align: left;">
                <h2 style="margin: 0;">${k.cim}</h2>
                <h3 style="color:#7f8c8d; font-weight: normal; margin-bottom: 15px;">${k.szerzo}</h3>
                
                <div class="tech-details" style="background:#f9f9f9; padding:15px; border-radius:8px; font-size:14px; margin-bottom:20px; border: 1px solid #eee;">
                    <p style="margin:5px 0;"><strong>Kiadó:</strong> ${k.kiado || '-'}</p>
                    <p style="margin:5px 0;"><strong>Kiadási év:</strong> ${k.kiadas_eve || '-'}</p>
                    <p style="margin:5px 0;"><strong>ISBN:</strong> ${k.isbn || '-'}</p>
                    <p style="margin:5px 0;"><strong>Oldalszám:</strong> ${k.oldalszam || '-'} oldal</p>
                    <p style="margin:5px 0; color: ${k.keszlet > 0 ? '#27ae60' : '#e74c3c'}; font-weight: bold;">
                        <strong>Készlet:</strong> ${k.keszlet > 0 ? k.keszlet + ' db' : 'Nincs készleten'}
                    </p>
                </div>

                <div style="font-size:28px; color:#e44d26; font-weight:bold; margin-bottom:20px;">
                    ${Number(k.ar).toLocaleString()} Ft
                </div>

                <form action="kosar_kezelo.php" method="POST">
                    <input type="hidden" name="id" value="${k.id}">
                    <button type="submit" style="background:#27ae60; color:white; border:none; padding:15px; width:100%; border-radius:10px; cursor:pointer; font-weight:bold; font-size: 1.1rem;">
                        🛒 KOSÁRBA TESZEM
                    </button>
                </form>
            </div>
        </div>
    `;
    document.getElementById('konyvModal').style.display = "block";
    document.body.style.overflow = "hidden";
}

function bezárModal() { document.getElementById('konyvModal').style.display = "none"; document.body.style.overflow = "auto"; }
window.onclick = (e) => { if (e.target == document.getElementById('konyvModal')) bezárModal(); }
</script>
</body>
</html>