<?php
session_start();

if (!isset($_SESSION['logged']) || $_SESSION['tipo'] != "admin") {
    echo json_encode(["success" => false, "message" => "Non autorizzato"]);
    exit;
}


if (!isset($_POST['tipo']) || !isset($_POST['codice_officina'])) {
    echo json_encode(["success" => false, "message" => "Dati mancanti"]);
    exit;
}

$tipo            = $_POST['tipo'];
$codice_officina = $_POST['codice_officina'];

require_once __DIR__ . "/../classi/GestioneDB.php";
$db = new GestioneDB();

if ($tipo == "servizio") {
    if (!isset($_POST['codice_servizio'])) {
        echo json_encode(["success" => false, "message" => "Codice servizio mancante"]);
        exit;
    }
    $codice_servizio = $_POST['codice_servizio'];
    if ($db->associaServizioOfficina($codice_officina, $codice_servizio)) {
        echo json_encode(["success" => true, "message" => "Servizio associato all officina"]);
    } else {
        echo json_encode(["success" => false, "message" => "Errore associazione"]);
    }

} else if ($tipo == "accessorio") {
    if (!isset($_POST['codice_articolo']) || !isset($_POST['quantita'])) {
        echo json_encode(["success" => false, "message" => "Dati accessorio mancanti"]);
        exit;
    }
    $codice_articolo = $_POST['codice_articolo'];
    $quantita        = $_POST['quantita'];
    if ($db->associaAccessorioOfficina($codice_officina, $codice_articolo, $quantita)) {
        echo json_encode(["success" => true, "message" => "Accessorio associato all officina"]);
    } else {
        echo json_encode(["success" => false, "message" => "Errore associazione"]);
    }

} else if ($tipo == "ricambio") {
    if (!isset($_POST['codice_pezzo']) || !isset($_POST['quantita'])) {
        echo json_encode(["success" => false, "message" => "Dati ricambio mancanti"]);
        exit;
    }
    $codice_pezzo = $_POST['codice_pezzo'];
    $quantita     = $_POST['quantita'];
    if ($db->associaRicambioOfficina($codice_officina, $codice_pezzo, $quantita)) {
        echo json_encode(["success" => true, "message" => "Ricambio associato all officina"]);
    } else {
        echo json_encode(["success" => false, "message" => "Errore associazione"]);
    }

} else {
    echo json_encode(["success" => false, "message" => "Tipo non valido"]);
}
?>
