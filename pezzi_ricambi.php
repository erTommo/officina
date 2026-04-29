<?php require_once "magazziniere_check.php"; ?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Pannello Magaziniere</title>
</head>
<body>

<h1>Pannello Magaziniere</h1>
<p>
    Benvenuto, <?php echo $_SESSION['username']; ?> |
    <a href="officine.php">Lista Officine</a> |
    <a href="admin_associa.php">Associa a Officine</a> |
    <a href="logout.php">Logout</a>
</p>
<hr>

<hr>


<script src="js/magazziniere.js"></script>

</body>
</html>
