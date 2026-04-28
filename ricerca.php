<?php session_start(); ?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Ricerca Officine</title>
</head>
<body>

<h1>Ricerca per Servizio</h1>
<p>
    <?php if (isset($_SESSION['logged']) && $_SESSION['logged'] == true): ?>
        Benvenuto, <?php echo $_SESSION['username']; ?> |
        <?php if ($_SESSION['tipo'] == "admin"): ?>
            <a href="admin.php">Pannello Admin</a> |
        <?php endif; ?>
        <a href="logout.php">Logout</a> |
    <?php else: ?>
        <a href="login_page.php">Login</a> |
    <?php endif; ?>
    <a href="officine.php">Tutte le officine</a>
</p>
<hr>

<label>Seleziona un servizio:</label><br>
<select id="servizio">
    <option value="">-- scegli --</option>
</select>
<button onclick="cerca()">Cerca</button>

<br><br>

<div id="risultati"></div>

<script src="js/ricerca.js"></script>

</body>
</html>
