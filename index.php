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
    <link rel="stylesheet" href="stilus.css">
    <style>
        body { margin: 0; padding: 20px; font-family: 'Segoe UI', sans-serif; background: #f0f2f5; overflow-x: hidden; }
        
        .row-title { 
            color: #2c3e50; font-size: 26px; font-weight: 800; margin: 40px 0 20px 5px; 
            border-left: 6px solid #e44d26; padding-left: 15px; text-transform: uppercase; letter-spacing: 1px;
        }

        .book-row {
            display: flex; overflow-x: auto; gap: 20px; padding: 15px 5px;
            cursor: grab; user-select: none; scrollbar-width: none; scroll-behavior: smooth;
        }
        .book-row::-webkit-scrollbar { display: none; }
        .book-row:active { cursor: grabbing; scroll-behavior: auto; }

        .page-wrapper { display: flex; gap: 30px; max-width: 1500px; margin: auto; align-items: flex-start; }
        .main-content { flex: 1; min-width: 0; }
        .sidebar { width: 320px; position: sticky; top: 90px; display: flex; flex-direction: column; gap: 20px; }

        .konyv-kartya { flex: 0 0 210px; background: white; padding: 15px; border-radius: 12px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05); transition: 0.3s; cursor: pointer; }
        .konyv-kartya img { width: 100%; height: 280px; object-fit: cover; border-radius: 6px; pointer-events: none; }
        
        .promo-box { color: white; padding: 25px; border-radius: 15px; text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
        .promo-box img { width: 100%; border-radius: 8px; margin: 15px 0; max-height: 200px; object-fit: cover; }
        .month-box { background: linear-gradient(135deg, #2c3e50, #3498db); }
        .sale-box { background: linear-gradient(135deg, #e44d26, #f1c40f); }

        .header { display: flex; justify-content: space-between; align-items: center; background: #2c3e50; color: white; padding: 15px 30px; border-radius: 15px; margin-bottom: 20px; position: sticky; top: 10px; z-index: 1000; }
        .header h1 a { color: white; text-decoration: none; }
        
        .modal { display: none; position: fixed; z-index: 2000; left: 0; top: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); backdrop-filter: blur(10px); }
        .modal-tartalom { background: white; margin: 5% auto; padding: 40px; border-radius: 20px; width: 80%; max-width: 850px; position: relative; }

        .scrollbar-visible {
            scrollbar-width: thin !important;
            scrollbar-color: #e44d26 #f0f2f5 !important;
            padding-bottom: 25px !important;
        }
        .scrollbar-visible::-webkit-scrollbar { display: block !important; height: 6px; }
        .scrollbar-visible::-webkit-scrollbar-track { background: #e0e4e8; border-radius: 10px; }
        .scrollbar-visible::-webkit-scrollbar-thumb { background: #e44d26; border-radius: 10px; }
    </style>
</head>
<body>

<div class="header">
    <h1>📚 <a href="index.php">BookShop</a></h1>
    <div style="display:flex; align-items:center; gap:20px;">
        <a href="admin.php" style="color:#bdc3c7; text-decoration:none;">Admin</a>
        <a href="kosar.php" style="background:#e44d26; color:white; padding:10px 20px; border-radius:20px; text-decoration:none; font-weight:bold;">🛒 Kosár</a>
    </div>
</div>

<div class="page-wrapper">
    <div class="main-content">
        
        <h2 class="row-title">Friss kínálatunk</h2>
        <div class="book-row">
            <?php
            $res = $conn->query("SELECT * FROM konyvek ORDER BY id DESC LIMIT 10");
            while ($k = $res->fetch_assoc()):
                $k_json = htmlspecialchars(json_encode($k), ENT_QUOTES, 'UTF-8');
            ?>
                <div class="konyv-kartya" onclick='megnyitModal(<?= $k_json ?>)'>
                    <img src="img/<?= htmlspecialchars($k['kep_url']) ?>">
                    <h4 style="margin:10px 0; height:40px; overflow:hidden;"><?= htmlspecialchars($k['cim']) ?></h4>
                    <span style="color:#e44d26; font-weight:bold;"><?= number_format($k['ar'], 0, '', ' ') ?> Ft</span>
                </div>
            <?php endwhile; ?>
        </div>

        <h2 class="row-title">Kiemelt ajánlataink</h2>
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:20px; margin-bottom:40px;">
            <?php
            $fixed = $conn->query("SELECT * FROM konyvek ORDER BY RAND() LIMIT 3");
            while ($f = $fixed->fetch_assoc()):
                $f_json = htmlspecialchars(json_encode($f), ENT_QUOTES, 'UTF-8');
            ?>
                <div style="background:white; border-radius:15px; overflow:hidden; box-shadow:0 5px 15px rgba(0,0,0,0.1); cursor:pointer;" onclick='megnyitModal(<?= $f_json ?>)'>
                    <img src="img/<?= htmlspecialchars($f['kep_url']) ?>" style="width:100%; height:200px; object-fit:cover;">
                    <div style="padding:15px; text-align:center;">
                        <h3 style="margin:5px 0;"><?= htmlspecialchars($f['cim']) ?></h3>
                        <p style="color:#e44d26; font-weight:bold; font-size:1.2em;"><?= number_format($f['ar'], 0, '', ' ') ?> Ft</p>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

        <h2 class="row-title">Népszerű válogatás</h2>
        <div class="book-row scrollbar-visible">
            <?php
            $res2 = $conn->query("SELECT * FROM konyvek ORDER BY RAND() LIMIT 10");
            while ($k2 = $res2->fetch_assoc()):
                $k2_json = htmlspecialchars(json_encode($k2), ENT_QUOTES, 'UTF-8');
            ?>
                <div class="konyv-kartya" onclick='megnyitModal(<?= $k2_json ?>)'>
                    <img src="img/<?= htmlspecialchars($k2['kep_url']) ?>">
                    <h4 style="margin:10px 0; height:40px; overflow:hidden;"><?= htmlspecialchars($k2['cim']) ?></h4>
                    <span style="color:#e44d26; font-weight:bold;"><?= number_format($k2['ar'], 0, '', ' ') ?> Ft</span>
                </div>
            <?php endwhile; ?>
        </div>
    </div>

    <div class="sidebar">
        <?php
        $h_res = $conn->query("SELECT * FROM konyvek WHERE kiemelt_statusz = 'honap' LIMIT 1");
        if ($h = $h_res->fetch_assoc()):
            $h_json = htmlspecialchars(json_encode($h), ENT_QUOTES, 'UTF-8');
        ?>
        <div class="promo-box month-box">
            <small>HÓNAP KÖNYVE</small>
            <h4><?= htmlspecialchars($h['cim']) ?></h4>
            <img src="img/<?= htmlspecialchars($h['kep_url']) ?>">
            <button onclick='megnyitModal(<?= $h_json ?>)' style="background:white; border:none; padding:10px; width:100%; border-radius:5px; font-weight:bold; cursor:pointer;">MEGNÉZEM</button>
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
            <img src="img/<?= htmlspecialchars($a['kep_url']) ?>">
            <button onclick='megnyitModal(<?= $a_json ?>)' style="background:white; border:none; padding:10px; width:100%; border-radius:5px; font-weight:bold; cursor:pointer;">ÉRDEKEL</button>
        </div>
        <?php endif; ?>

        <div style="background:white; padding:20px; border-radius:15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <h3 style="margin:0 0 15px 0; border-bottom:2px solid #e44d26; padding-bottom:5px;">🏆 Top 5</h3>
            <?php
            $top = $conn->query("SELECT * FROM konyvek LIMIT 5");
            while($t = $top->fetch_assoc()):
                $t_json = htmlspecialchars(json_encode($t), ENT_QUOTES, 'UTF-8');
            ?>
                <div style="display:flex; gap:10px; margin-bottom:12px; cursor:pointer;" onclick='megnyitModal(<?= $t_json ?>)'>
                    <img src="img/<?= htmlspecialchars($t['kep_url']) ?>" style="width:40px; height:60px; object-fit:cover; border-radius:4px;">
                    <div>
                        <h4 style="margin:0; font-size:12px;"><?= htmlspecialchars($t['cim']) ?></h4>
                        <span style="color:#e44d26; font-size:11px; font-weight:bold;"><?= number_format($t['ar'], 0, '', ' ') ?> Ft</span>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</div>

<div id="konyvModal" class="modal">
    <div class="modal-tartalom">
        <span onclick="bezárModal()" style="position:absolute; right:20px; top:10px; font-size:30px; cursor:pointer;">&times;</span>
        <div id="modal-adatok"></div>
    </div>
</div>

<script>
const sliders = document.querySelectorAll('.book-row');
sliders.forEach(slider => {
    let isDown = false;
    let startX;
    let scrollLeft;

    slider.addEventListener('mousedown', (e) => {
        isDown = true;
        slider.style.scrollBehavior = 'auto';
        startX = e.pageX - slider.offsetLeft;
        scrollLeft = slider.scrollLeft;
    });
    slider.addEventListener('mouseleave', () => isDown = false);
    slider.addEventListener('mouseup', () => {
        isDown = false;
        slider.style.scrollBehavior = 'smooth';
    });
    slider.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - slider.offsetLeft;
        const walk = (x - startX) * 2.5;
        slider.scrollLeft = scrollLeft - walk;
    });
});

function megnyitModal(k) {
    const d = document.getElementById('modal-adatok');
    d.innerHTML = `
        <div style="display:flex; gap:30px; align-items: flex-start;">
            <img src="img/${k.kep_url}" style="width:300px; border-radius:10px; box-shadow:0 10px 20px rgba(0,0,0,0.2);">
            <div style="flex:1;">
                <h2 style="margin:0;">${k.cim}</h2>
                <h3 style="color:#7f8c8d; font-weight:normal; margin-bottom:10px;">${k.szerzo}</h3>
                
                <div style="background:#f9f9f9; padding:15px; border-radius:8px; font-size:14px; margin-bottom:20px;">
                    <p style="margin:5px 0;"><strong>Kiadó:</strong> ${k.kiado || '-'}</p>
                    <p style="margin:5px 0;"><strong>Kiadási év:</strong> ${k.kiadas_eve || '-'}</p>
                    <p style="margin:5px 0;"><strong>ISBN:</strong> ${k.isbn || '-'}</p>
                    <p style="margin:5px 0;"><strong>Nyelv:</strong> ${k.nyelv || 'Magyar'}</p>
                    <p style="margin:5px 0;"><strong>Oldalszám:</strong> ${k.oldalszam || '-'} oldal</p>
                </div>

                <div style="font-size:32px; color:#e44d26; font-weight:bold; margin-bottom:20px;">
                    ${Number(k.ar).toLocaleString()} Ft
                </div>

                <form action="kosar_kezelo.php" method="POST">
                    <input type="hidden" name="id" value="${k.id}">
                    <button type="submit" style="background:#27ae60; color:white; border:none; padding:15px 30px; border-radius:10px; font-weight:bold; cursor:pointer; width:100%; font-size:18px;">
                        🛒 KOSÁRBA TESZEM
                    </button>
                </form>
                
                <p style="margin-top:15px; font-size:13px; color:${k.keszlet > 0 ? '#27ae60' : '#e74c3c'}">
                    <strong>Készlet:</strong> ${k.keszlet > 0 ? k.keszlet + ' db elérhető' : 'Jelenleg nem elérhető'}
                </p>
            </div>
        </div>
    `;
    document.getElementById('konyvModal').style.display = "block";
    document.body.style.overflow = "hidden";
}

function bezárModal() {
    document.getElementById('konyvModal').style.display = "none";
    document.body.style.overflow = "auto";
}

window.onclick = (e) => { if (e.target == document.getElementById('konyvModal')) bezárModal(); }
</script>
</body>
</html>