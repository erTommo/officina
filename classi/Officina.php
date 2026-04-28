<?php

class Officina
{
    public $codice;
    public $denominazione;
    public $indirizzo;
    public $servizi;
    public $ricambi;
    public $accessori;

    public function __construct()
    {
        $this->servizi   = [];
        $this->ricambi   = [];
        $this->accessori = [];
    }

    public function setCodice($c) 
    { 
        $this->codice = $c; 
    }
    public function setDenominazione($d) 
    { 
        $this->denominazione = $d; 
    }
    public function setIndirizzo($i) 
    { 
        $this->indirizzo = $i; 
    }

    public function addServizio($s)   
    { 
        $this->servizi[]   = $s; 
    }
    public function addRicambio($r)   
    { 
        $this->ricambi[]   = $r; 
    }
    public function addAccessorio($a) 
    { 
        $this->accessori[] = $a; 
    }

    public function toArray()
    {
        $serviziArr   = [];
        $ricambiArr   = [];
        $accessoriArr = [];

        foreach ($this->servizi as $s) {
            $serviziArr[] = $s->toArray();
        }
        foreach ($this->ricambi as $r) {
            $ricambiArr[] = $r->toArray();
        }
        foreach ($this->accessori as $a) {
            $accessoriArr[] = $a->toArray();
        }

        return [
            "codice"        => $this->codice,
            "denominazione" => $this->denominazione,
            "indirizzo"     => $this->indirizzo,
            "servizi"       => $serviziArr,
            "ricambi"       => $ricambiArr,
            "accessori"     => $accessoriArr
        ];
    }
}
?>
