<?php
session_start();

if (!isset($_SESSION['logged']) || $_SESSION['logged'] != true) {
    echo json_encode(["success" => false, "message" => "Non autorizzato"]);
    exit;
}

require_once __DIR__ . "/../classi/GestioneDB.php";
require_once __DIR__ . "/../classi/Accessorio.php";

$db    = new GestioneDB();
$righe = $db->getAccessori();

$lista = [];
foreach ($righe as $riga) {
    $accessorio = new Accessorio();
    $accessorio->setCodice($riga['codice_articolo']);
    $accessorio->setDescrizione($riga['descrizione']);
    $accessorio->setCostoUnitario($riga['costo_unitario']);
    $lista[] = $accessorio->toArray();
}

echo json_encode(["success" => true, "data" => $lista]);
?>
