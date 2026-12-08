-- SQLITE
-- personne(id, nom, prenom, email, date_creation, date_modification)
-- client(id, id_personne, date_creation, date_modification)
-- utilisateur(id, id_personne, id_role, mot_de_passe, date_creation, date_modification)
-- role(id, nom)
-- livre(id, titre, auteur, date_publication, quantite, date_creation, date_modification)
-- livre_categorie(id_livre, id_categorie)
-- categorie(id, nom)
-- emprunt(id, date_creation, date_modification, date_retour_max, date_retour)
-- emprunt_details(id, id_emprunt, id_livre)

CREATE TABLE IF NOT EXISTS personne (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    date_creation TEXT,
    date_modification TEXT
);

CREATE TABLE IF NOT EXISTS client (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_personne INTEGER NOT NULL,
    date_creation TEXT,
    date_modification TEXT,
    FOREIGN KEY (id_personne) REFERENCES personne(id)
);

CREATE TABLE IF NOT EXISTS utilisateur (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_personne INTEGER NOT NULL,
    id_role INTEGER NOT NULL,
    mot_de_passe TEXT NOT NULL,
    date_creation TEXT,
    date_modification TEXT,
    FOREIGN KEY (id_personne) REFERENCES personne(id),
    FOREIGN KEY (id_role) REFERENCES role(id)
);

CREATE TABLE IF NOT EXISTS role (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS livre (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    titre TEXT NOT NULL,
    auteur TEXT NOT NULL,
    quantite INTEGER NOT NULL,
    date_publication TEXT,
    date_creation TEXT,
    date_modification TEXT
);

CREATE TABLE IF NOT EXISTS categorie (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS livre_categorie (
    id_livre INTEGER NOT NULL,
    id_categorie INTEGER NOT NULL,
    PRIMARY KEY (id_livre, id_categorie),
    FOREIGN KEY (id_livre) REFERENCES livre(id),
    FOREIGN KEY (id_categorie) REFERENCES categorie(id)
);

CREATE TABLE IF NOT EXISTS emprunt (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    date_creation TEXT,
    date_modification TEXT,
    date_retour_max TEXT,
    date_retour TEXT
);

CREATE TABLE IF NOT EXISTS emprunt_details (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    id_emprunt INTEGER NOT NULL,
    id_livre INTEGER NOT NULL,
    FOREIGN KEY (id_emprunt) REFERENCES emprunt(id),
    FOREIGN KEY (id_livre) REFERENCES livre(id)
);