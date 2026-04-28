<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<h1>Login</h1>

<label>Username:</label><br>
<input type="text" id="username"><br><br>

<label>Password:</label><br>
<input type="password" id="password"><br><br>

<button onclick="login()">Accedi</button>

<p id="messaggio"></p>

<p>Non hai un account? <a href="register_page.php">Registrati</a></p>
<p>Vuoi vedere le officine? <a href="officine.php">Vai alle officine</a></p>

<script src="js/login.js"></script>

</body>
</html>
