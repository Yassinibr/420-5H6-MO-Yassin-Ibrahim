SET NAMES utf8mb4;

-- Comptes utilisés par l'authentification (models/Compte.php).
-- Les comptes se créent depuis la page /inscription : le mot de passe y est haché.

CREATE TABLE compte (
  id_compte INT NOT NULL AUTO_INCREMENT,
  nom VARCHAR(100) NOT NULL,
  identifiant VARCHAR(100) NOT NULL,
  mot_de_passe VARCHAR(255) NOT NULL,
  PRIMARY KEY (id_compte),
  UNIQUE INDEX identifiant_unique (identifiant)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4;
