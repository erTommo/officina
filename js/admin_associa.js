
document.addEventListener("DOMContentLoaded", function() {
    caricaOfficine();
    caricaServizi();
    caricaAccessori();
    caricaRicambi();
});

function caricaOfficine() {
    fetch("api/getOfficine.php")
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        if (data.success) {
            var selectIds = ["officina_servizio", "officina_accessorio", "officina_ricambio"];
            for (var k = 0; k < selectIds.length; k++) {
                var select = document.getElementById(selectIds[k]);
                for (var i = 0; i < data.data.length; i++) {
                    var o = data.data[i];
                    var option = document.createElement("option");
                    option.value = o.codice;
                    option.innerHTML = o.denominazione;
                    select.appendChild(option);
                }
            }
        }
    })
    .catch(function(err) {
        console.log("Errore caricamento officine");
    });
}

function caricaServizi() {
    fetch("api/getServizi.php")
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        if (data.success) {
            var select = document.getElementById("servizio_da_associare");
            for (var i = 0; i < data.data.length; i++) {
                var s = data.data[i];
                var option = document.createElement("option");
                option.value = s.codice;
                option.innerHTML = s.descrizione;
                select.appendChild(option);
            }
        }
    })
    .catch(function(err) {
        console.log("Errore caricamento servizi");
    });
}

function caricaAccessori() {
    fetch("api/getAccessori.php")
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        if (data.success) {
            var select = document.getElementById("accessorio_da_associare");
            for (var i = 0; i < data.data.length; i++) {
                var a = data.data[i];
                var option = document.createElement("option");
                option.value = a.codice;
                option.innerHTML = a.descrizione;
                select.appendChild(option);
            }
        }
    })
    .catch(function(err) {
        console.log("Errore caricamento accessori");
    });
}

function caricaRicambi() {
    fetch("api/getRicambi.php")
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        if (data.success) {
            var select = document.getElementById("ricambio_da_associare");
            for (var i = 0; i < data.data.length; i++) {
                var r = data.data[i];
                var option = document.createElement("option");
                option.value = r.codice;
                option.innerHTML = r.descrizione;
                select.appendChild(option);
            }
        }
    })
    .catch(function(err) {
        console.log("Errore caricamento ricambi");
    });
}

function associaServizio() {
    var codice_officina  = document.getElementById("officina_servizio").value;
    var codice_servizio  = document.getElementById("servizio_da_associare").value;

    if (codice_officina == "" || codice_servizio == "") {
        document.getElementById("msg_assoc_servizio").innerHTML = "Seleziona officina e servizio";
        return;
    }

    var formData = new FormData();
    formData.append("tipo", "servizio");
    formData.append("codice_officina", codice_officina);
    formData.append("codice_servizio", codice_servizio);

    fetch("api/associaOfficina.php", {
        method: "POST",
        body: formData
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        document.getElementById("msg_assoc_servizio").innerHTML = data.message;
    })
    .catch(function(err) {
        document.getElementById("msg_assoc_servizio").innerHTML = "Errore di connessione";
    });
}

function associaAccessorio() {
    var codice_officina  = document.getElementById("officina_accessorio").value;
    var codice_articolo  = document.getElementById("accessorio_da_associare").value;
    var quantita         = document.getElementById("quantita_accessorio").value;

    if (codice_officina == "" || codice_articolo == "") {
        document.getElementById("msg_assoc_accessorio").innerHTML = "Seleziona officina e accessorio";
        return;
    }

    var formData = new FormData();
    formData.append("tipo", "accessorio");
    formData.append("codice_officina", codice_officina);
    formData.append("codice_articolo", codice_articolo);
    formData.append("quantita", quantita);

    fetch("api/associaOfficina.php", {
        method: "POST",
        body: formData
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        document.getElementById("msg_assoc_accessorio").innerHTML = data.message;
    })
    .catch(function(err) {
        document.getElementById("msg_assoc_accessorio").innerHTML = "Errore di connessione";
    });
}

function associaRicambio() {
    var codice_officina = document.getElementById("officina_ricambio").value;
    var codice_pezzo    = document.getElementById("ricambio_da_associare").value;
    var quantita        = document.getElementById("quantita_ricambio").value;

    if (codice_officina == "" || codice_pezzo == "") {
        document.getElementById("msg_assoc_ricambio").innerHTML = "Seleziona officina e ricambio";
        return;
    }

    var formData = new FormData();
    formData.append("tipo", "ricambio");
    formData.append("codice_officina", codice_officina);
    formData.append("codice_pezzo", codice_pezzo);
    formData.append("quantita", quantita);

    fetch("api/associaOfficina.php", {
        method: "POST",
        body: formData
    })
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        document.getElementById("msg_assoc_ricambio").innerHTML = data.message;
    })
    .catch(function(err) {
        document.getElementById("msg_assoc_ricambio").innerHTML = "Errore di connessione";
    });
}
