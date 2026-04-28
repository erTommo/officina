function aggiungiServizio() {
    var descrizione  = document.getElementById("servizio_descrizione").value;
    var costo_orario = document.getElementById("servizio_costo").value;

    if (descrizione == "" || costo_orario == "") {
        document.getElementById("msg_servizio").innerHTML = "Compila tutti i campi";
        return;
    }

    var formData = new FormData();
    formData.append("descrizione", descrizione);
    formData.append("costo_orario", costo_orario);

    fetch("api/aggiungiServizio.php", {
        method: "POST",
        body: formData
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        document.getElementById("msg_servizio").innerHTML = data.message;
        if (data.success) {
            document.getElementById("servizio_descrizione").value = "";
            document.getElementById("servizio_costo").value = "";
        }
    })
    .catch(function(err) {
        document.getElementById("msg_servizio").innerHTML = "Errore di connessione";
    });
}

function aggiungiAccessorio() {
    var descrizione    = document.getElementById("accessorio_descrizione").value;
    var costo_unitario = document.getElementById("accessorio_costo").value;

    if (descrizione == "" || costo_unitario == "") {
        document.getElementById("msg_accessorio").innerHTML = "Compila tutti i campi";
        return;
    }

    var formData = new FormData();
    formData.append("descrizione", descrizione);
    formData.append("costo_unitario", costo_unitario);

    fetch("api/aggiungiAccessorio.php", {
        method: "POST",
        body: formData
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        document.getElementById("msg_accessorio").innerHTML = data.message;
        if (data.success) {
            document.getElementById("accessorio_descrizione").value = "";
            document.getElementById("accessorio_costo").value = "";
        }
    })
    .catch(function(err) {
        document.getElementById("msg_accessorio").innerHTML = "Errore di connessione";
    });
}

function aggiungiRicambio() {
    var descrizione    = document.getElementById("ricambio_descrizione").value;
    var costo_unitario = document.getElementById("ricambio_costo").value;

    if (descrizione == "" || costo_unitario == "") {
        document.getElementById("msg_ricambio").innerHTML = "Compila tutti i campi";
        return;
    }

    var formData = new FormData();
    formData.append("descrizione", descrizione);
    formData.append("costo_unitario", costo_unitario);

    fetch("api/aggiungiRicambio.php", {
        method: "POST",
        body: formData
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        document.getElementById("msg_ricambio").innerHTML = data.message;
        if (data.success) {
            document.getElementById("ricambio_descrizione").value = "";
            document.getElementById("ricambio_costo").value = "";
        }
    })
    .catch(function(err) {
        document.getElementById("msg_ricambio").innerHTML = "Errore di connessione";
    });
}
