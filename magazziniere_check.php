<?php
session_start();
if (!isset($_SESSION['logged']) || $_SESSION['logged'] != true) {
    header("Location: login_page.php");
    exit;
}
if ($_SESSION['tipo'] != "magazziniere") {
    header("Location: officine.php");
    exit;
}
?>
