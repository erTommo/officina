<?php require_once "magazziniere_check.php"; ?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Pannello Magazziniere</title>
</head>
<body>

<h1>Pannello Magazziniere</h1>
<p>
    Benvenuto, <?php echo $_SESSION['username']; ?> |
    <a href="officine.php">Lista Officine</a> |
    <a href="logout.php">Logout</a>
</p>
<hr>

<h2>Ricambi nella tua officina</h2>
<div id="lista_ricambi">
    <p>Caricamento</p>
</div>

<hr>

<h2>Aggiungi quantita ricambio</h2>
<label>Ricambio:</label><br>
<select id="select_ricambio_aggiungi">
    <option value="">-- scegli ricambio --</option>
</select><br>
<label>Quantita da aggiungere:</label><br>
<input type="number" id="quantita_aggiungi" value="1" min="1"><br><br>
<button onclick="aggiungi()">Aggiungi</button>
<p id="msg_aggiungi"></p>

<hr>

<h2>Rimuovi quantita ricambio</h2>
<label>Ricambio:</label><br>
<select id="select_ricambio_rimuovi">
    <option value="">-- scegli ricambio --</option>
</select><br>
<label>Quantita da rimuovere:</label><br>
<input type="number" id="quantita_rimuovi" value="1" min="1"><br><br>
<button onclick="rimuovi()">Rimuovi</button>
<p id="msg_rimuovi"></p>

<script src="js/magazziniere.js"></script>

</body>
</html>
