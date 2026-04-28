<?php
session_start();

if (!isset($_SESSION['logged']) || $_SESSION['tipo'] != "admin") {
    echo json_encode(["success" => false, "message" => "Non autorizzato"]);
    exit;
}

if (!isset($_POST['descrizione']) || !isset($_POST['costo_unitario'])) {
    echo json_encode(["success" => false, "message" => "Dati mancanti"]);
    exit;
}

$descrizione    = $_POST['descrizione'];
$costo_unitario = $_POST['costo_unitario'];

require_once __DIR__ . "/../classi/GestioneDB.php";
$db = new GestioneDB();

if ($db->inserisciAccessorio($descrizione, $costo_unitario)) {
    echo json_encode(["success" => true, "message" => "Accessorio aggiunto"]);
} else {
    echo json_encode(["success" => false, "message" => "Errore durante inserimento"]);
}
?>
