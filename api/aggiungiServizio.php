<?php
session_start();

if (!isset($_SESSION['logged']) || $_SESSION['tipo'] != "admin") {
    echo json_encode(["success" => false, "message" => "Non autorizzato"]);
    exit;
}

if (!isset($_POST['descrizione']) || !isset($_POST['costo_orario'])) {
    echo json_encode(["success" => false, "message" => "Dati mancanti"]);
    exit;
}

$descrizione  = $_POST['descrizione'];
$costo_orario = $_POST['costo_orario'];

require_once __DIR__ . "/../classi/GestioneDB.php";
$db = new GestioneDB();

if ($db->inserisciServizio($descrizione, $costo_orario)) {
    echo json_encode(["success" => true, "message" => "Servizio aggiunto"]);
} else {
    echo json_encode(["success" => false, "message" => "Errore durante l inserimento"]);
}
?>
