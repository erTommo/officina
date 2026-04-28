<?php
session_start();

if (!isset($_SESSION['logged']) || $_SESSION['logged'] != true) {
    echo json_encode(["success" => false, "message" => "Non autorizzato"]);
    exit;
}

require_once __DIR__ . "/../classi/GestioneDB.php";
require_once __DIR__ . "/../classi/Ricambio.php";

$db    = new GestioneDB();

$righe = $db->getRicambi();

$lista = [];
foreach ($righe as $riga) {
    $ricambio = new Ricambio();
    $ricambio->setCodice($riga['codice_pezzo']);
    $ricambio->setDescrizione($riga['descrizione']);
    $ricambio->setCostoUnitario($riga['costo_unitario']);
    $lista[] = $ricambio->toArray();
}

echo json_encode(["success" => true, "data" => $lista]);
?>
