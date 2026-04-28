<?php
session_start();

require_once __DIR__ . "/../classi/GestioneDB.php";
require_once __DIR__ . "/../classi/Servizio.php";

$db   = new GestioneDB();
$righe = $db->getServizi();

$lista = [];
foreach ($righe as $riga) {
    $servizio = new Servizio();
    $servizio->setCodice($riga['codice']);
    $servizio->setDescrizione($riga['descrizione']);
    $servizio->setCostoOrario($riga['costo_orario']);
    $lista[] = $servizio->toArray();
}

echo json_encode(["success" => true, "data" => $lista]);
?>
