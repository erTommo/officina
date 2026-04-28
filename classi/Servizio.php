<?php

class Servizio
{
    public $codice;
    public $descrizione;
    public $costo_orario;

    public function __construct() {}

    public function setCodice($c)
    {
        $this->codice = $c;
    }

    public function setDescrizione($d)
    {
        $this->descrizione = $d;
    }

    public function setCostoOrario($co)
    {
        $this->costo_orario = $co;
    }

    public function toArray()
    {
        return [
            "codice"       => $this->codice,
            "descrizione"  => $this->descrizione,
            "costo_orario" => $this->costo_orario
        ];
    }
}
?>