<?php

class Credenziali
{
    public function __construct() {}

    public function doLogin($user, $password)
    {
        require_once __DIR__ . "/GestioneDB.php";
        $db  = new GestioneDB();
        return $db->queryLogin($user, $password);
    }

    public function doRegister($user, $password, $mail)
    {
        require_once __DIR__ . "/GestioneDB.php";
        $db = new GestioneDB();
        $r  = $db->query("INSERT INTO users (username, password , mail) VALUES ('$user', '$password', '$mail')");
        if ($r) {
            return true;
        }
        return false;
    }
}
?>
