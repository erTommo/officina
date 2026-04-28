CREATE DATABASE esame_officina;
USE esame_officina;

CREATE TABLE officina (
    codice INT PRIMARY KEY,
    denominazione VARCHAR(100),
    indirizzo VARCHAR(100)
);

CREATE TABLE servizio (
    codice INT PRIMARY KEY,
    descrizione VARCHAR(150),
    costo_orario DECIMAL(10,2)
);

CREATE TABLE accessorio (
    codice_articolo INT PRIMARY KEY,
    descrizione VARCHAR(150),
    costo_unitario DECIMAL(10,2)
);

CREATE TABLE pezzo_ricambio (
    codice_pezzo INT PRIMARY KEY,
    descrizione VARCHAR(150),
    costo_unitario DECIMAL(10,2)
);

CREATE TABLE tipo_intervento (
    codice INT PRIMARY KEY,
    descrizione VARCHAR(100)
);

CREATE TABLE users (
    username VARCHAR(50) PRIMARY KEY,
    mail VARCHAR(50),
    cognome VARCHAR(50),
    nome VARCHAR(50),
    telefono VARCHAR(20),
    password VARCHAR(50),
    tipo VARCHAR(50)
);

CREATE TABLE autoveicolo (
    targa VARCHAR(10) PRIMARY KEY,
    n_telaio VARCHAR(50),
    descrizione VARCHAR(100),
    anno_costruzione INT
);

CREATE TABLE dipendente (
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(50)
);

CREATE TABLE intervento (
    codice INT PRIMARY KEY,
    data DATE,
    codice_officina INT,
    targa VARCHAR(10),
    codice_username VARCHAR(50),
    codice_tipo INT,
    FOREIGN KEY (codice_officina) REFERENCES officina(codice),
    FOREIGN KEY (targa) REFERENCES autoveicolo(targa),
    FOREIGN KEY (codice_username) REFERENCES users(username),
    FOREIGN KEY (codice_tipo) REFERENCES tipo_intervento(codice)
);

CREATE TABLE officina_accessorio (
    codice_officina INT,
    codice_articolo INT,
    quantita INT,
    PRIMARY KEY (codice_officina, codice_articolo),
    FOREIGN KEY (codice_officina) REFERENCES officina(codice),
    FOREIGN KEY (codice_articolo) REFERENCES accessorio(codice_articolo)
);

CREATE TABLE officina_pezzo (
    codice_officina INT,
    codice_pezzo INT,
    quantita INT,
    PRIMARY KEY (codice_officina, codice_pezzo),
    FOREIGN KEY (codice_officina) REFERENCES officina(codice),
    FOREIGN KEY (codice_pezzo) REFERENCES pezzo_ricambio(codice_pezzo)
);

CREATE TABLE officina_servizio (
    codice_officina INT,
    codice_servizio INT,
    PRIMARY KEY (codice_officina, codice_servizio),
    FOREIGN KEY (codice_officina) REFERENCES officina(codice),
    FOREIGN KEY (codice_servizio) REFERENCES servizio(codice)
);

CREATE TABLE intervento_servizio (
    codice_intervento INT,
    codice_servizio INT,
    ore DECIMAL(5,2),
    PRIMARY KEY (codice_intervento, codice_servizio),
    FOREIGN KEY (codice_intervento) REFERENCES intervento(codice),
    FOREIGN KEY (codice_servizio) REFERENCES servizio(codice)
);

CREATE TABLE intervento_accessorio (
    codice_intervento INT,
    codice_articolo INT,
    PRIMARY KEY (codice_intervento, codice_articolo),
    FOREIGN KEY (codice_intervento) REFERENCES intervento(codice),
    FOREIGN KEY (codice_articolo) REFERENCES accessorio(codice_articolo)
);

CREATE TABLE intervento_pezzo (
    codice_intervento INT,
    codice_pezzo INT,
    quantita INT,
    PRIMARY KEY (codice_intervento, codice_pezzo),
    FOREIGN KEY (codice_intervento) REFERENCES intervento(codice),
    FOREIGN KEY (codice_pezzo) REFERENCES pezzo_ricambio(codice_pezzo)
);