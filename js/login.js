function login() {
    var username = document.getElementById("username").value;
    var password = document.getElementById("password").value;

    if (username == "" || password == "") {
        document.getElementById("messaggio").innerHTML = "Inserisci username e password";
        return;
    }

    var formData = new FormData();
    formData.append("username", username);
    formData.append("password", password);

    fetch("api/login.php", {
        method: "POST",
        body: formData
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        if (data.success) {
            window.location.href = "officine.php";
        } else {
            document.getElementById("messaggio").innerHTML = data.message;
        }
    })
    .catch(function(err) {
        document.getElementById("messaggio").innerHTML = "Errore di connessione";
    });
}
