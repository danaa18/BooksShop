<?php
session_start();
if (isset($_GET['id'])) {
    unset($_SESSION['kosar'][$_GET['id']]);
}
header("Location: kosar.php");
exit();