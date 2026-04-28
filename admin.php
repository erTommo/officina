<?php require_once "admin_check.php"; ?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Pannello Admin</title>
</head>
<body>

<h1>Pannello Admin</h1>
<p>
    Benvenuto, <?php echo $_SESSION['username']; ?> |
    <a href="officine.php">Lista Officine</a> |
    <a href="admin_associa.php">Associa a Officine</a> |
    <a href="logout.php">Logout</a>
</p>
<hr>

<h2>Aggiungi Servizio</h2>
<label>Descrizione:</label><br>
<input type="text" id="servizio_descrizione"><br>
<label>Costo orario (euro):</label><br>
<input type="number" step="0.01" id="servizio_costo"><br><br>
<button onclick="aggiungiServizio()">Aggiungi Servizio</button>
<p id="msg_servizio"></p>

<hr>

<h2>Aggiungi Accessorio</h2>
<label>Descrizione:</label><br>
<input type="text" id="accessorio_descrizione"><br>
<label>Costo unitario (euro):</label><br>
<input type="number" step="0.01" id="accessorio_costo"><br><br>
<button onclick="aggiungiAccessorio()">Aggiungi Accessorio</button>
<p id="msg_accessorio"></p>

<hr>

<h2>Aggiungi Ricambio</h2>
<label>Descrizione:</label><br>
<input type="text" id="ricambio_descrizione"><br>
<label>Costo unitario (euro):</label><br>
<input type="number" step="0.01" id="ricambio_costo"><br><br>
<button onclick="aggiungiRicambio()">Aggiungi Ricambio</button>
<p id="msg_ricambio"></p>

<script src="js/admin.js"></script>

</body>
</html>
