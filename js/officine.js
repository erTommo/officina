document.addEventListener("DOMContentLoaded", function() {
    caricaOfficine();
});

function caricaOfficine() {
    fetch("api/getOfficine.php")
    .then(function(response) {
        return response.json();
    })
    .then(function(data) {
        if (data.success) {
            mostraOfficine(data.data);
        } else {
            document.getElementById("contenuto").innerHTML = "<p>" + data.message + "</p>";
        }
    })
    .catch(function(err) {
        document.getElementById("contenuto").innerHTML = "<p>Errore nel caricamento</p>";
    });
}

function mostraOfficine(officine) {
    var contenuto = document.getElementById("contenuto");
    contenuto.innerHTML = "";

    if (officine.length == 0) {
        contenuto.innerHTML = "<p>Nessuna officina trovata</p>";
        return;
    }

    for (var i = 0; i < officine.length; i++) {
        var o = officine[i];

        var html = "<div>";
        html += "<h2>" + o.denominazione + "</h2>";
        html += "<p>Indirizzo: " + o.indirizzo + "</p>";

        html += "<p><strong>Servizi offerti:</strong></p><ul>";
        if (o.servizi.length == 0) {
            html += "<li>Nessun servizio disponibile</li>";
        } else {
            for (var j = 0; j < o.servizi.length; j++) {
                var s = o.servizi[j];
                html += "<li>" + s.descrizione + " - " + s.costo_orario + " euro/ora</li>";
            }
        }
        html += "</ul>";

        html += "<p><strong>Pezzi di ricambio:</strong></p><ul>";
        if (o.ricambi.length == 0) {
            html += "<li>Nessun ricambio disponibile</li>";
        } else {
            for (var j = 0; j < o.ricambi.length; j++) {
                var r = o.ricambi[j];
                html += "<li>" + r.descrizione + " - " + r.costo_unitario + " euro - quantita: " + r.quantita + "</li>";
            }
        }
        html += "</ul>";

        html += "<p><strong>Accessori:</strong></p><ul>";
        if (o.accessori.length == 0) {
            html += "<li>Nessun accessorio disponibile</li>";
        } else {
            for (var j = 0; j < o.accessori.length; j++) {
                var a = o.accessori[j];
                html += "<li>" + a.descrizione + " - " + a.costo_unitario + " euro - quantita: " + a.quantita + "</li>";
            }
        }
        html += "</ul>";

        html += "<hr></div>";
        contenuto.innerHTML += html;
    }
}
