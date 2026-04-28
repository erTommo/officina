<?php require_once "admin_check.php"; ?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Associa a Officina</title>
</head>
<body>

<h1>Associa Elementi alle Officine</h1>
<p>
    Benvenuto, <?php echo $_SESSION['username']; ?> |
    <a href="officine.php">Lista Officine</a> |
    <a href="admin.php">Pannello Admin</a> |
    <a href="logout.php">Logout</a>
</p>
<hr>

<h2>Associa Servizio a Officina</h2>
<label>Officina:</label><br>
<select id="officina_servizio">
    <option value="">-- scegli --</option>
</select><br>
<label>Servizio:</label><br>
<select id="servizio_da_associare">
    <option value="">-- scegli --</option>
</select><br><br>
<button onclick="associaServizio()">Associa Servizio</button>
<p id="msg_assoc_servizio"></p>

<hr>

<h2>Associa Accessorio a Officina</h2>
<label>Officina:</label><br>
<select id="officina_accessorio">
    <option value="">-- scegli --</option>
</select><br>
<label>Accessorio:</label><br>
<select id="accessorio_da_associare">
    <option value="">-- scegli --</option>
</select><br>
<label>Quantita:</label><br>
<input type="number" id="quantita_accessorio" value="1"><br><br>
<button onclick="associaAccessorio()">Associa Accessorio</button>
<p id="msg_assoc_accessorio"></p>

<hr>

<h2>Associa Ricambio a Officina</h2>
<label>Officina:</label><br>
<select id="officina_ricambio">
    <option value="">-- scegli --</option>
</select><br>
<label>Ricambio:</label><br>
<select id="ricambio_da_associare">
    <option value="">-- scegli --</option>
</select><br>
<label>Quantita:</label><br>
<input type="number" id="quantita_ricambio" value="1"><br><br>
<button onclick="associaRicambio()">Associa Ricambio</button>
<p id="msg_assoc_ricambio"></p>

<script src="js/admin_associa.js"></script>

</body>
</html>
