<?php
session_start();
if (empty($_SESSION['kosar'])) { 
    header("Location: index.php"); 
    exit(); 
}

// Foxpost automaták lekérése
$api_url = "https://cdn.foxpost.hu/apt-list.json";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); 
$response = curl_exec($ch);
curl_close($ch);

$automatak_adat = json_decode($response, true);

$varosok = [];
if ($automatak_adat) {
    foreach ($automatak_adat as $a) {
        $varosok[$a['city']][] = $a;
    }
    ksort($varosok);
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <title>Pénztár - BookShop</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #fdfdfd; padding: 20px; color: #333; }
        .container { max-width: 600px; margin: 0 auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        h1 { color: #2c3e50; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-top: 10px; }
        h3 { margin-top: 25px; color: #34495e; }
        .form-csoport { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], input[type="email"], select { 
            padding: 12px; width: 100%; border: 1px solid #ddd; border-radius: 6px; box-sizing: border-box; font-size: 16px;
        }
        .vissza-link {
            display: inline-block; margin-bottom: 20px; text-decoration: none; color: #666; font-weight: bold;
            padding: 8px 15px; border: 1px solid #ddd; border-radius: 6px; background: #f9f9f9; transition: 0.3s;
        }
        .vissza-link:hover { background: #eee; color: #e44d26; border-color: #e44d26; }
        .szallitas-valaszto { background: #f8f9fa; padding: 15px; border-radius: 8px; margin: 15px 0; border: 1px solid #eee; }
        
        #hazhoz_mezok, #foxpost_mezok, #szemelyes_mezok, #kartya_mezok { 
            background: #f1f4f7; padding: 20px; border-radius: 8px; margin-top: 15px; border-left: 5px solid #3498db; 
        }
        
        /* Fizetési kártya mezők színe legyen kicsit más, hogy elváljon */
        #kartya_mezok { border-left-color: #e44d26; background: #fff5f2; }
        
        .rejtett { display: none; }
        
        .rendeles-gomb { 
            background: #27ae60; color: white; padding: 15px; border: none; cursor: pointer; 
            font-size: 18px; font-weight: bold; width: 100%; border-radius: 6px; margin-top: 30px; transition: 0.3s;
        }
        .rendeles-gomb:hover { background: #219150; }

        .kapcsolat {
            margin-top: 40px; padding: 20px; background: #fff; border: 1px dashed #ccc; border-radius: 10px; font-size: 0.9em; color: #555; text-align: center;
        }
    </style>
</head>
<body>

<div class="container">
    <a href="index.php" class="vissza-link">← Vásárlás folytatása</a>

    <h1>📝 Adatok megadása</h1>

    <form action="rendeles_mentes.php" method="POST">
        <div class="form-csoport">
            <label>Teljes név</label>
            <input type="text" name="vasarlo_neve" placeholder="Minta János" required>
        </div>
        <div class="form-csoport">
            <label>E-mail cím</label>
            <input type="email" name="email" placeholder="janos@email.hu" required>
        </div>

        <h3>🚚 Szállítási mód</h3>
        <div class="szallitas-valaszto">
            <input type="radio" name="szallitas" value="hazhoz" id="r_hazhoz" checked onclick="valtoztat()"> 
            <label for="r_hazhoz" style="display:inline; cursor:pointer; margin-right: 10px;"> Házhozszállítás</label>
            <br>
            <input type="radio" name="szallitas" value="foxpost" id="r_foxpost" onclick="valtoztat()"> 
            <label for="r_foxpost" style="display:inline; cursor:pointer; margin-right: 10px;"> Foxpost automata</label>
            <br>
            <input type="radio" name="szallitas" value="szemelyes" id="r_szemelyes" onclick="valtoztat()"> 
            <label for="r_szemelyes" style="display:inline; cursor:pointer;"> Személyes átvétel</label>
        </div>

        <div id="hazhoz_mezok">
            <label>Szállítási cím:</label>
            <div class="form-csoport"><input type="text" name="varos" placeholder="Város"></div>
            <div class="form-csoport"><input type="text" name="utca" placeholder="Utca, házszám"></div>
        </div>

        <div id="foxpost_mezok" class="rejtett">
            <label>Válassz Foxpost automatát:</label>
            <select name="foxpost_id" id="fox_select">
                <option value="">-- Válassz automatát --</option>
                <?php if ($varosok): ?>
                    <?php foreach ($varosok as $varos => $lista): ?>
                        <optgroup label="<?= htmlspecialchars($varos) ?>">
                            <?php foreach ($lista as $auto): ?>
                                <option value="<?= htmlspecialchars($auto['name'] . ' (' . $auto['address'] . ')') ?>">
                                    <?= htmlspecialchars($auto['name']) ?> (<?= htmlspecialchars($auto['address']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </optgroup>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <div id="szemelyes_mezok" class="rejtett">
            <p><strong>Átvételi pontunk:</strong> 1052 Budapest, Deák Ferenc tér 1.</p>
            <input type="hidden" name="atveteli_pont" value="Személyes átvétel: Budapest, Deák tér">
        </div>

        <h3>💳 Fizetési mód</h3>
        <div class="szallitas-valaszto">
            <input type="radio" name="fizetes" value="kartya" id="f_kartya" checked onclick="valtoztat()"> 
            <label for="f_kartya" style="display:inline; cursor:pointer; margin-right: 10px;"> Bankkártyás fizetés</label>
            <br>
            <input type="radio" name="fizetes" value="utanvet" id="f_utanvet" onclick="valtoztat()"> 
            <label for="f_utanvet" style="display:inline; cursor:pointer;"> Utánvét (átvételkor fizetendő)</label>
        </div>

        <div id="kartya_mezok">
            <label>Kártyaadatok:</label>
            <div class="form-csoport">
                <input type="text" name="kartyaszam" placeholder="0000 0000 0000 0000">
            </div>
            <div style="display: flex; gap: 10px;">
                <input type="text" name="lejarat" placeholder="MM/YY" style="flex: 1;">
                <input type="text" name="cvc" placeholder="CVC" style="flex: 1;">
            </div>
            <p style="font-size: 0.8em; color: #666; margin-top: 10px;">🔒 Biztonságos kártyás fizetés</p>
        </div>

        <button type="submit" class="rendeles-gomb">Rendelés véglegesítése</button>
    </form>

    <div class="kapcsolat">
        <h4>📞 Ügyfélszolgálat & Kapcsolat</h4>
        <p><strong>Telefon:</strong> +36 30 123 4567 | <strong>Email:</strong> info@bookshop.hu</p>
    </div>
</div>

<script>
function valtoztat() {
    var hazhoz = document.getElementById('hazhoz_mezok');
    var foxpost = document.getElementById('foxpost_mezok');
    var szemelyes = document.getElementById('szemelyes_mezok');
    var kartya = document.getElementById('kartya_mezok');
    var foxSelect = document.getElementById('fox_select');
    
    // Szállítási módok kezelése
    hazhoz.style.display = 'none';
    foxpost.style.display = 'none';
    szemelyes.style.display = 'none';
    foxSelect.required = false;

    if(document.getElementById('r_foxpost').checked) {
        foxpost.style.display = 'block';
        foxSelect.required = true;
    } else if(document.getElementById('r_hazhoz').checked) {
        hazhoz.style.display = 'block';
    } else if(document.getElementById('r_szemelyes').checked) {
        szemelyes.style.display = 'block';
    }

    // Fizetési mód kezelése
    if(document.getElementById('f_kartya').checked) {
        kartya.style.display = 'block';
    } else {
        kartya.style.display = 'none';
    }
}
</script>

</body>
</html>