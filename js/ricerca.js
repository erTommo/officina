document.addEventListener("DOMContentLoaded", function() {
    caricaServizi();
});

function caricaServizi() {
    fetch("api/getServizi.php")
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        if (data.success) {
            var select = document.getElementById("servizio");
            for (var i = 0; i < data.data.length; i++) {
                var s = data.data[i];
                var option = document.createElement("option");
                option.value = s.codice;
                option.innerHTML = s.descrizione;
                select.appendChild(option);
            }
        } else {
            document.getElementById("risultati").innerHTML = "<p>Errore nel caricamento servizi</p>";
        }
    })
    .catch(function(err) {
        document.getElementById("risultati").innerHTML = "<p>Errore nel caricamento servizi</p>";
    });
}

function cerca() {
    var idServizio = document.getElementById("servizio").value;

    if (idServizio == "") {
        document.getElementById("risultati").innerHTML = "<p>Seleziona un servizio</p>";
        return;
    }

    fetch("api/cercaOfficine.php?servizio=" + idServizio)
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        if (data.success) {
            mostraRisultati(data.data);
        } else {
            document.getElementById("risultati").innerHTML = "<p>" + data.message + "</p>";
        }
    })
    .catch(function(err) {
        document.getElementById("risultati").innerHTML = "<p>Errore nella ricerca</p>";
    });
}

function mostraRisultati(officine) {
    var risultati = document.getElementById("risultati");

    if (officine.length == 0) {
        risultati.innerHTML = "<p>Nessuna officina trovata per questo servizio</p>";
        return;
    }

    var html = "<h2>Officine trovate:</h2><ul>";
    for (var i = 0; i < officine.length; i++) {
        var o = officine[i];
        html += "<li><strong>" + o.denominazione + "</strong> - " + o.indirizzo + "</li>";
    }
    html += "</ul>";
    risultati.innerHTML = html;
}
