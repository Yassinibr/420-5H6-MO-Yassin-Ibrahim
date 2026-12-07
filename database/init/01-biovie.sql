SET NAMES utf8mb4;

-- Tables de Biovie, d'après le modèle SQL/MySQLWorkbench.mwb.
-- L'image MySQL exécute ce script dans la base indiquée par DB_DATABASE (.env),
-- seulement lors de la première initialisation du volume mysql_data.
-- Les clés primaires de rendez_vous et commande sont simples : MySQL 8.4 exige
-- une clé unique sur la colonne référencée par une clé étrangère.

CREATE TABLE client (
  id_client INT NOT NULL AUTO_INCREMENT,
  nom__client VARCHAR(45) NOT NULL,
  prenom_client VARCHAR(45) NOT NULL,
  email_client VARCHAR(45) NOT NULL,
  mdp_client VARCHAR(45) NOT NULL,
  PRIMARY KEY (id_client)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE coiffeuse (
  id_coiffeuse INT NOT NULL AUTO_INCREMENT,
  nom_coiffeuse VARCHAR(45) NOT NULL,
  prenom_coiffeuse VARCHAR(45) NOT NULL,
  specialite VARCHAR(45) NULL,
  PRIMARY KEY (id_coiffeuse)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE service (
  id_service INT NOT NULL AUTO_INCREMENT,
  nom_service VARCHAR(45) NOT NULL,
  description_service VARCHAR(45) NULL,
  prix_service DECIMAL(10,2) NOT NULL,
  duree VARCHAR(45) NOT NULL,
  servicecol VARCHAR(45) NULL,
  PRIMARY KEY (id_service)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE rendez_vous (
  id_rendez_vous INT NOT NULL AUTO_INCREMENT,
  `date` VARCHAR(45) NOT NULL,
  heure VARCHAR(45) NULL,
  statut VARCHAR(45) NULL,
  id_client INT NOT NULL,
  id_coiffeuse INT NOT NULL,
  id_service INT NOT NULL,
  PRIMARY KEY (id_rendez_vous),
  INDEX fk_rendez_vous_client_idx (id_client),
  INDEX fk_rendez_vous_coiffeuse1_idx (id_coiffeuse),
  INDEX fk_rendez_vous_service1_idx (id_service),
  CONSTRAINT fk_rendez_vous_client FOREIGN KEY (id_client) REFERENCES client (id_client),
  CONSTRAINT fk_rendez_vous_coiffeuse1 FOREIGN KEY (id_coiffeuse) REFERENCES coiffeuse (id_coiffeuse),
  CONSTRAINT fk_rendez_vous_service1 FOREIGN KEY (id_service) REFERENCES service (id_service)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE produit (
  id_produit INT NOT NULL AUTO_INCREMENT,
  nom_produit VARCHAR(45) NOT NULL,
  description_produit VARCHAR(45) NULL,
  prix_produit DECIMAL(10,2) NOT NULL,
  stock VARCHAR(45) NOT NULL,
  PRIMARY KEY (id_produit)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE commande (
  id_commande INT NOT NULL AUTO_INCREMENT,
  date_commande VARCHAR(45) NOT NULL,
  statut_commande VARCHAR(45) NOT NULL,
  id_client INT NOT NULL,
  PRIMARY KEY (id_commande),
  INDEX fk_commande_client1_idx (id_client),
  CONSTRAINT fk_commande_client1 FOREIGN KEY (id_client) REFERENCES client (id_client)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;

CREATE TABLE ligne_commande (
  quantite VARCHAR(45) NOT NULL,
  prix VARCHAR(45) NOT NULL,
  id_commande INT NOT NULL,
  id_produit INT NOT NULL,
  PRIMARY KEY (id_commande, id_produit),
  INDEX fk_ligne_commande_commande1_idx (id_commande),
  INDEX fk_ligne_commande_produit1_idx (id_produit),
  CONSTRAINT fk_ligne_commande_commande1 FOREIGN KEY (id_commande) REFERENCES commande (id_commande),
  CONSTRAINT fk_ligne_commande_produit1 FOREIGN KEY (id_produit) REFERENCES produit (id_produit)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;
