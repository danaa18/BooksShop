<?php
session_start(); // Elindítjuk a munkamenetet, hogy emlékezzünk a kosárra

// Ellenőrizzük, hogy érkezett-e ID a gombtól
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    // 1. Ha még egyáltalán nincs kosár, létrehozunk egy üres tömböt
    if (!isset($_SESSION['kosar'])) {
        $_SESSION['kosar'] = [];
    }

    // 2. Ha a könyv már benne van a kosárban, növeljük a darabszámot
    if (isset($_SESSION['kosar'][$id])) {
        $_SESSION['kosar'][$id]++;
    } 
    // 3. Ha még nincs benne, adjuk hozzá 1-es darabszámmal
    else {
        $_SESSION['kosar'][$id] = 1;
    }
}

// Visszaküldjük a júzert az index.php-ra (vagy ahonnan jött)
header("Location: index.php");
exit();
?>