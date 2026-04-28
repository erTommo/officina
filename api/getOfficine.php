<?php
session_start();

require_once __DIR__ . "/../classi/GestioneDB.php";
require_once __DIR__ . "/../classi/Officina.php";
require_once __DIR__ . "/../classi/Servizio.php";
require_once __DIR__ . "/../classi/Ricambio.php";
require_once __DIR__ . "/../classi/Accessorio.php";

$db = new GestioneDB();

$righeOfficine = $db->getOfficine();

$lista = [];

foreach ($righeOfficine as $riga) {
    $officina = new Officina();
    $officina->setCodice($riga['codice']);
    $officina->setDenominazione($riga['denominazione']);
    $officina->setIndirizzo($riga['indirizzo']);

    $righeServizi = $db->getServiziByOfficina($riga['codice']);
    foreach ($righeServizi as $rs) {
        $servizio = new Servizio();
        $servizio->setCodice($rs['codice']);
        $servizio->setDescrizione($rs['descrizione']);
        $servizio->setCostoOrario($rs['costo_orario']);
        $officina->addServizio($servizio);
    }

    $righeRicambi = $db->getRicambiByOfficina($riga['codice']);
    foreach ($righeRicambi as $rr) {
        $ricambio = new Ricambio();
        $ricambio->setCodice($rr['codice_pezzo']);
        $ricambio->setDescrizione($rr['descrizione']);
        $ricambio->setCostoUnitario($rr['costo_unitario']);
        $ricambio->setQuantita($rr['quantita']);
        $officina->addRicambio($ricambio);
    }

    $righeAccessori = $db->getAccessoriByOfficina($riga['codice']);
    foreach ($righeAccessori as $ra) {
        $accessorio = new Accessorio();
        $accessorio->setCodice($ra['codice_articolo']);
        $accessorio->setDescrizione($ra['descrizione']);
        $accessorio->setCostoUnitario($ra['costo_unitario']);
        $accessorio->setQuantita($ra['quantita']);
        $officina->addAccessorio($accessorio);
    }

    $lista[] = $officina->toArray();
}

echo json_encode(["success" => true, "data" => $lista]);
?>
