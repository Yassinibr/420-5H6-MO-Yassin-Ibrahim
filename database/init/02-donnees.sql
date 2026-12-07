SET NAMES utf8mb4;

-- Données de démonstration pour tester la liste et le détail des rendez-vous.
-- mdp_client reste vide : aucun mot de passe lisible n'est enregistré dans SQL ni dans Git.

INSERT INTO client (nom__client, prenom_client, email_client, mdp_client) VALUES
  ('Tremblay', 'Sophie', 'sophie.tremblay@exemple.com', ''),
  ('Gagnon', 'Marc', 'marc.gagnon@exemple.com', ''),
  ('Roy', 'Amélie', 'amelie.roy@exemple.com', '');

INSERT INTO coiffeuse (nom_coiffeuse, prenom_coiffeuse, specialite) VALUES
  ('Côté', 'Julie', 'Coloration'),
  ('Bouchard', 'Nadia', 'Coupe et coiffure'),
  ('Lefebvre', 'Chloé', 'Soins capillaires');

INSERT INTO service (nom_service, description_service, prix_service, duree) VALUES
  ('Coupe femme', 'Coupe, lavage et mise en plis', 55.00, '60 min'),
  ('Coloration', 'Coloration complète', 90.00, '120 min'),
  ('Soin hydratant', 'Soin profond pour cheveux secs', 40.00, '45 min');

INSERT INTO rendez_vous (`date`, heure, statut, id_client, id_coiffeuse, id_service) VALUES
  ('2026-12-10', '10:00', 'Confirmé', 1, 1, 2),
  ('2026-12-10', '13:30', 'Confirmé', 2, 2, 1),
  ('2026-12-11', '09:00', 'Confirmé', 3, 3, 3);

INSERT INTO produit (nom_produit, description_produit, prix_produit, stock) VALUES
  ('Shampoing doux', 'Pour cheveux normaux', 18.99, '25'),
  ('Masque réparateur', 'Pour cheveux abîmés', 24.50, '12');
