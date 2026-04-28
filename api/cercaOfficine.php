<?php
session_start();

if (!isset($_GET['servizio']) || $_GET['servizio'] == "") {
    echo json_encode(["success" => false, "message" => "Parametro servizio mancante"]);
    exit;
}

$id_servizio = $_GET['servizio'];

require_once __DIR__ . "/../classi/GestioneDB.php";
require_once __DIR__ . "/../classi/Officina.php";

$db   = new GestioneDB();
$righe = $db->cercaOfficinePerServizio($id_servizio);

$lista = [];
foreach ($righe as $riga) {
    $officina = new Officina();
    $officina->setCodice($riga['codice']);
    $officina->setDenominazione($riga['denominazione']);
    $officina->setIndirizzo($riga['indirizzo']);
    $lista[] = $officina->toArray();
}

echo json_encode(["success" => true, "data" => $lista]);
?>
