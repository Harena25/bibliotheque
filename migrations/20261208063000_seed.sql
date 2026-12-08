-- personne(id, nom, prenom, email, mot_de_passe, date_creation, date_modification)
-- client(id, id_personne, date_creation, date_modification)
-- utilisateur(id, id_personne, id_role, date_creation, date_modification)
-- role(id, nom)
-- livre(id, titre, auteur, date_publication, genre, date_creation, date_modification)
-- livre_categorie(id_livre, id_categorie)
-- categorie(id, nom)
-- emprunt(id, date_creation, date_modification)
-- emprunt_details(id, id_emprunt, id_livre)

-- 1. Roles
INSERT INTO role (id, nom) VALUES
    (1, 'ADMIN'),
    (2, 'GESTIONNAIRE'),
    (3, 'UTILISATEUR'),
    (4, 'VISITEUR');

-- 2. Personnes (utilisateurs staff + clients)
INSERT INTO personne (id, nom, prenom, email, mot_de_passe, date_creation, date_modification) VALUES
    (1, 'Rakoto', 'Andry', 'andry.rakoto@biblio.mg', '$2y$10$examplehashadmin01', '2026-01-10 08:00:00', '2026-01-10 08:00:00'),
    (2, 'Rabe', 'Miora', 'miora.rabe@biblio.mg', '$2y$10$examplehashbiblio02', '2026-01-12 09:15:00', '2026-01-12 09:15:00'),
    (3, 'Randria', 'Hery', 'hery.randria@mail.mg', '$2y$10$examplehashclient03', '2026-02-01 10:30:00', '2026-02-01 10:30:00'),
    (4, 'Razafy', 'Soa', 'soa.razafy@mail.mg', '$2y$10$examplehashclient04', '2026-02-05 14:20:00', '2026-02-05 14:20:00'),
    (5, 'Andrian', 'Tiana', 'tiana.andrian@mail.mg', '$2y$10$examplehashclient05', '2026-02-14 16:45:00', '2026-02-14 16:45:00');

-- 3. Utilisateurs (liés aux personnes 1 et 2)
INSERT INTO utilisateur (id, id_personne, id_role, date_creation, date_modification) VALUES
    (1, 1, 1, '2026-01-10 08:05:00', '2026-01-10 08:05:00'),
    (2, 2, 2, '2026-01-12 09:20:00', '2026-01-12 09:20:00'),
    (3, 3, 3, '2026-02-01 10:40:00', '2026-02-01 10:40:00'),
    (4, 4, 3, '2026-02-05 14:30:00', '2026-02-05 14:30:00'),
    (5, 5, 3, '2026-02-14 16:55:00', '2026-02-14 16:55:00');

-- 4. Clients (liés aux personnes 3, 4 et 5)
INSERT INTO client (id, id_personne, date_creation, date_modification) VALUES
    (1, 3, '2026-02-01 10:35:00', '2026-02-01 10:35:00'),
    (2, 4, '2026-02-05 14:25:00', '2026-02-05 14:25:00'),
    (3, 5, '2026-02-14 16:50:00', '2026-02-14 16:50:00');

-- 5. Categories
INSERT INTO categorie (id, nom) VALUES
    (1, 'Informatique'),
    (2, 'Science-Fiction'),
    (3, 'Histoire'),
    (4, 'Roman');

-- 6. Livres
INSERT INTO livre (id, titre, auteur, date_publication, genre, date_creation, date_modification) VALUES
    (1, 'Clean Code', 'Robert C. Martin', '2008-08-01', 'Technique', '2026-01-15 11:00:00', '2026-01-15 11:00:00'),
    (2, 'Dune', 'Frank Herbert', '1965-08-01', 'Science-Fiction', '2026-01-16 11:30:00', '2026-01-16 11:30:00'),
    (3, 'Sapiens', 'Yuval Noah Harari', '2011-01-01', 'Essai', '2026-01-18 13:00:00', '2026-01-18 13:00:00'),
    (4, 'Les Miserables', 'Victor Hugo', '1862-01-01', 'Classique', '2026-01-20 15:10:00', '2026-01-20 15:10:00'),
    (5, 'Designing Data-Intensive Applications', 'Martin Kleppmann', '2017-03-16', 'Technique', '2026-01-22 17:00:00', '2026-01-22 17:00:00');

-- 7. Associations livre_categorie (plusieurs catégories possibles par livre)
INSERT INTO livre_categorie (id_livre, id_categorie) VALUES
    (1, 1),
    (2, 2),
    (2, 4),
    (3, 3),
    (4, 4),
    (5, 1);

-- 8. Emprunts
INSERT INTO emprunt (id, date_creation, date_modification) VALUES
    (1, '2026-03-01 09:00:00', '2026-03-01 09:00:00'),
    (2, '2026-03-05 14:15:00', '2026-03-05 14:15:00');

-- 9. Details des emprunts
INSERT INTO emprunt_details (id, id_emprunt, id_livre) VALUES
    (1, 1, 1),
    (2, 1, 2),
    (3, 2, 3);
