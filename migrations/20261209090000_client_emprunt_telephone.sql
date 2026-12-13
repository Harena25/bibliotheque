-- SQLITE
-- Etape "Adherents (clients)" :
--   * emprunt.id_client  : qui a emprunte (necessaire pour "emprunts en cours" d'un adherent)
--   * personne.telephone : affiche dans la liste et le formulaire des adherents

ALTER TABLE emprunt ADD COLUMN id_client INTEGER REFERENCES client(id);

ALTER TABLE personne ADD COLUMN telephone TEXT;

-- Rattache les emprunts de demonstration du seed a des clients
UPDATE emprunt SET id_client = 1 WHERE id = 1;
UPDATE emprunt SET id_client = 2 WHERE id = 2;

CREATE INDEX IF NOT EXISTS idx_emprunt_client ON emprunt (id_client, date_retour);
