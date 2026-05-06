<?php session_start(); ?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Officine</title>
</head>
<body>

<h1>Lista Officine</h1>
<p>
    <?php if (isset($_SESSION['logged']) && $_SESSION['logged'] == true): ?>
        Benvenuto, <?php echo $_SESSION['username']; ?> |
        <a href="ricerca.php">Cerca per servizio</a> |
        <?php if ($_SESSION['tipo'] == "admin"): ?>
            <a href="admin.php">Pannello Admin</a> |
        <?php endif; ?>
        <?php if ($_SESSION['tipo'] == "magazziniere"): ?>
            <a href="magazziniere.php">Pannello Magazziniere</a> |
        <?php endif; ?>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="login_page.php">Login</a> |
        <a href="register_page.php">Registrati</a> |
        <a href="ricerca.php">Cerca per servizio</a>
    <?php endif; ?>
</p>
<hr>

<div id="contenuto">
    <p>Caricamento...</p>
</div>

<script src="js/officine.js"></script>

</body>
</html>
