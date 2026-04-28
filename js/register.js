function registrati() {
    var username = document.getElementById("username").value;
    var password = document.getElementById("password").value;
    var mail = document.getElementById("mail").value;



    if (username == "" || password == "" || mail == "") {
        document.getElementById("messaggio").innerHTML = "Inserisci username, password o mail";
        return;
    }

    var formData = new FormData();
    formData.append("username", username);
    formData.append("password", password);
    formData.append("mail", mail);

    

    fetch("api/singUp.php", {
        method: "POST",
        body: formData
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        if (data.success) {
            document.getElementById("messaggio").innerHTML = "Registrazione completata! <a href='login_page.php'>Vai al login</a>";
        } else {
            document.getElementById("messaggio").innerHTML = data.message;
        }
    })
    .catch(function(err) {
        document.getElementById("messaggio").innerHTML = "Errore di connessione";
    });
}
