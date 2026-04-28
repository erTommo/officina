<?php

class Accessorio
{
    public $codice;
    public $descrizione;
    public $costo_unitario;
    public $quantita;

    public function __construct() {}

    public function setCodice($c)        
    { 
        $this->codice = $c; 
    }
    public function setDescrizione($d)   
    { 
        $this->descrizione = $d; 
    }
    public function setCostoUnitario($c) 
    { 
        $this->costo_unitario = $c;
     }
    public function setQuantita($q)      
    { 
        $this->quantita = $q; 
    }

    public function toArray()
    {
        return [
            "codice"         => $this->codice,
            "descrizione"    => $this->descrizione,
            "costo_unitario" => $this->costo_unitario,
            "quantita"       => $this->quantita
        ];
    }
}
?>
