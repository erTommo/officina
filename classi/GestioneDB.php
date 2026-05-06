<?php
ini_set('display_errors', 1); ini_set('display_startup_errors', 1); error_reporting(E_ALL);

require_once __DIR__ . '/../vendor/autoload.php'; 

$dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

class GestioneDB {
    private $connessione;

    public function __construct() {
        $host = $_ENV['DB_HOST'];
        $user = $_ENV['DB_USER'];
        $pass = $_ENV['DB_PASS'];
        $db   = $_ENV['DB_NAME'];

        $this->connessione = new mysqli($host, $user, $pass, $db);
        if ($this->connessione->connect_error) {
            die("Errore di connessione: " . $this->connessione->connect_error);
        }
    }

    public function query($query) {
        return $this->connessione->query($query);
    }


    public function queryLogin($username, $password) {
        $query = "SELECT * FROM users WHERE username = ? AND password = ?";
        $stmt  = $this->connessione->prepare($query);
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $risultato = $stmt->get_result();

        if ($risultato->num_rows > 0) {
            return $risultato->fetch_assoc();
        }
        return false;
    }


    public function getServizi() {
        $risultato = $this->connessione->query("SELECT * FROM servizio");
        $lista = [];
        if ($risultato && $risultato->num_rows > 0) {
            while ($riga = $risultato->fetch_assoc()) {
                $lista[] = $riga;
            }
        }
        return $lista;
    }

    public function getOfficine() {
        $risultato = $this->connessione->query("SELECT * FROM officina");
        $lista = [];
        if ($risultato && $risultato->num_rows > 0) {
            while ($riga = $risultato->fetch_assoc()) {
                $lista[] = $riga;
            }
        }
        return $lista;
    }

    public function getRicambi() {
        $risultato = $this->connessione->query("SELECT * FROM pezzo_ricambio");
        $lista = [];
        if ($risultato && $risultato->num_rows > 0) {
            while ($riga = $risultato->fetch_assoc()) {
                $lista[] = $riga;
            }
        }
        return $lista;
    }

    public function getAccessori() {
        $risultato = $this->connessione->query("SELECT * FROM accessorio");
        $lista = [];
        if ($risultato && $risultato->num_rows > 0) {
            while ($riga = $risultato->fetch_assoc()) {
                $lista[] = $riga;
            }
        }
        return $lista;
    }


    public function getServiziByOfficina($codice_officina) {
        $query = "SELECT s.codice, s.descrizione, s.costo_orario
                  FROM servizio s
                  INNER JOIN officina_servizio os ON s.codice = os.codice_servizio
                  WHERE os.codice_officina = ?";
        $stmt = $this->connessione->prepare($query);
        $stmt->bind_param("i", $codice_officina);
        $stmt->execute();
        $risultato = $stmt->get_result();
        $lista = [];
        if ($risultato && $risultato->num_rows > 0) {
            while ($riga = $risultato->fetch_assoc()) {
                $lista[] = $riga;
            }
        }
        return $lista;
    }

    public function getRicambiByOfficina($codice_officina) {
        $query = "SELECT p.codice_pezzo, p.descrizione, p.costo_unitario, op.quantita
                  FROM pezzo_ricambio p
                  INNER JOIN officina_pezzo op ON p.codice_pezzo = op.codice_pezzo
                  WHERE op.codice_officina = ?";
        $stmt = $this->connessione->prepare($query);
        $stmt->bind_param("i", $codice_officina);
        $stmt->execute();
        $risultato = $stmt->get_result();
        $lista = [];
        if ($risultato && $risultato->num_rows > 0) {
            while ($riga = $risultato->fetch_assoc()) {
                $lista[] = $riga;
            }
        }
        return $lista;
    }

    public function getAccessoriByOfficina($codice_officina) {
        $query = "SELECT a.codice_articolo, a.descrizione, a.costo_unitario, oa.quantita
                  FROM accessorio a
                  INNER JOIN officina_accessorio oa ON a.codice_articolo = oa.codice_articolo
                  WHERE oa.codice_officina = ?";
        $stmt = $this->connessione->prepare($query);
        $stmt->bind_param("i", $codice_officina);
        $stmt->execute();
        $risultato = $stmt->get_result();
        $lista = [];
        if ($risultato && $risultato->num_rows > 0) {
            while ($riga = $risultato->fetch_assoc()) {
                $lista[] = $riga;
            }
        }
        return $lista;
    }


    public function cercaOfficinePerServizio($id_servizio) {
        $query = "SELECT o.codice, o.denominazione, o.indirizzo
                  FROM officina o
                  INNER JOIN officina_servizio os ON o.codice = os.codice_officina
                  WHERE os.codice_servizio = ?";
        $stmt = $this->connessione->prepare($query);
        $stmt->bind_param("i", $id_servizio);
        $stmt->execute();
        $risultato = $stmt->get_result();
        $lista = [];
        if ($risultato && $risultato->num_rows > 0) {
            while ($riga = $risultato->fetch_assoc()) {
                $lista[] = $riga;
            }
        }
        return $lista;
    }


    public function inserisciServizio($descrizione, $costo_orario) {
        $query = "INSERT INTO servizio (descrizione, costo_orario) VALUES (?, ?)";
        $stmt  = $this->connessione->prepare($query);
        $stmt->bind_param("sd", $descrizione, $costo_orario);
        return $stmt->execute();
    }

    public function inserisciAccessorio($descrizione, $costo_unitario) {
        $query = "INSERT INTO accessorio (descrizione, costo_unitario) VALUES (?, ?)";
        $stmt  = $this->connessione->prepare($query);
        $stmt->bind_param("sd", $descrizione, $costo_unitario);
        return $stmt->execute();
    }

    public function inserisciRicambio($descrizione, $costo_unitario) {
        $query = "INSERT INTO pezzo_ricambio (descrizione, costo_unitario) VALUES (?, ?)";
        $stmt  = $this->connessione->prepare($query);
        $stmt->bind_param("sd", $descrizione, $costo_unitario);
        return $stmt->execute();
    }


    public function associaServizioOfficina($codice_officina, $codice_servizio) {
        $query = "INSERT IGNORE INTO officina_servizio (codice_officina, codice_servizio) VALUES (?, ?)";
        $stmt  = $this->connessione->prepare($query);
        $stmt->bind_param("ii", $codice_officina, $codice_servizio);
        return $stmt->execute();
    }

    public function associaAccessorioOfficina($codice_officina, $codice_articolo, $quantita) {
        $query = "INSERT INTO officina_accessorio (codice_officina, codice_articolo, quantita) VALUES (?, ?, ?)
                  ON DUPLICATE KEY UPDATE quantita = ?";
        $stmt  = $this->connessione->prepare($query);
        $stmt->bind_param("iiii", $codice_officina, $codice_articolo, $quantita, $quantita);
        return $stmt->execute();
    }

    public function associaRicambioOfficina($codice_officina, $codice_pezzo, $quantita) {
        $query = "INSERT INTO officina_pezzo (codice_officina, codice_pezzo, quantita) VALUES (?, ?, ?)
                  ON DUPLICATE KEY UPDATE quantita = ?";
        $stmt  = $this->connessione->prepare($query);
        $stmt->bind_param("iiii", $codice_officina, $codice_pezzo, $quantita, $quantita);
        return $stmt->execute();
    }

    public function getRicambiOfficina($codice_officina) {
        $query = "SELECT p.codice_pezzo, p.descrizione, p.costo_unitario, op.quantita
                  FROM pezzo_ricambio p
                  INNER JOIN officina_pezzo op ON p.codice_pezzo = op.codice_pezzo
                  WHERE op.codice_officina = ?";
        $stmt = $this->connessione->prepare($query);
        $stmt->bind_param("i", $codice_officina);
        $stmt->execute();
        $risultato = $stmt->get_result();
        $lista = [];
        if ($risultato && $risultato->num_rows > 0) {
            while ($riga = $risultato->fetch_assoc()) {
                $lista[] = $riga;
            }
        }
        return $lista;
    }

    public function aggiungiQuantitaRicambio($codice_officina, $codice_pezzo, $quantita_da_aggiungere) {
        $query = "INSERT INTO officina_pezzo (codice_officina, codice_pezzo, quantita) VALUES (?, ?, ?)
                  ON DUPLICATE KEY UPDATE quantita = quantita + ?";
        $stmt  = $this->connessione->prepare($query);
        $stmt->bind_param("iiii", $codice_officina, $codice_pezzo, $quantita_da_aggiungere, $quantita_da_aggiungere);
        return $stmt->execute();
    }

    public function rimuoviQuantitaRicambio($codice_officina, $codice_pezzo, $quantita_da_rimuovere) {
        $query = "SELECT quantita FROM officina_pezzo WHERE codice_officina = ? AND codice_pezzo = ?";
        $stmt  = $this->connessione->prepare($query);
        $stmt->bind_param("ii", $codice_officina, $codice_pezzo);
        $stmt->execute();
        $risultato = $stmt->get_result();

        if ($risultato->num_rows == 0) {
            return false; 
        }

        $riga = $risultato->fetch_assoc();
        $quantita_attuale = $riga['quantita'];

        if ($quantita_da_rimuovere >= $quantita_attuale) {
            
            $query2 = "DELETE FROM officina_pezzo WHERE codice_officina = ? AND codice_pezzo = ?";
            $stmt2  = $this->connessione->prepare($query2);
            $stmt2->bind_param("ii", $codice_officina, $codice_pezzo);
            return $stmt2->execute();
        } else {
            $nuova_quantita = $quantita_attuale - $quantita_da_rimuovere;
            $query2 = "UPDATE officina_pezzo SET quantita = ? WHERE codice_officina = ? AND codice_pezzo = ?";
            $stmt2  = $this->connessione->prepare($query2);
            $stmt2->bind_param("iii", $nuova_quantita, $codice_officina, $codice_pezzo);
            return $stmt2->execute();
        }
    }
}
?>
