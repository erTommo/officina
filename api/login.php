<?php
session_start();
ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);

if (isset($_POST['username']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    require_once __DIR__ . "/../classi/credenziali.php";
    $credenziali = new Credenziali();
    $utente = $credenziali->doLogin($username, $password);

    if ($utente) {
        $_SESSION['username'] = $utente['username'];
        $_SESSION['logged']   = true;
        $_SESSION['tipo']     = $utente['tipo'];
        $_SESSION['codice_officina'] = $utente['codice_officina'];
        ok("Login effettuato");
    } else {
        error("Username o password errati");
    }
} else {
    error("Dati mancanti");
}

function error($msg) {
    echo json_encode(["success" => false, "message" => $msg]);
    exit;
}
function ok($msg) {
    echo json_encode(["success" => true, "message" => $msg]);
    exit;
}
?>
