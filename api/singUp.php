<?php
if (isset($_POST['username']) && isset($_POST['password']) && isset($_POST['mail'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $password = $_POST['mail'];

    require_once __DIR__ . "/../classi/credenziali.php";
    $credenziali = new Credenziali();

    if ($credenziali->doRegister($username, $password, $mail)) {
        ok("Registrazione completata");
    } else {
        error("Registrazione fallita, username gia esistente");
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
