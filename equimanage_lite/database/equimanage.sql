-- ============================================================
-- EquiManage Lite - Schema e dati di esempio
-- Importa questo file in MySQL/MariaDB (phpMyAdmin o riga di comando):
--   mysql -u root -p < database/equimanage.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS equimanage
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE equimanage;

DROP TABLE IF EXISTS scadenze;
DROP TABLE IF EXISTS cavalli_proprietari;
DROP TABLE IF EXISTS cavalli;
DROP TABLE IF EXISTS proprietari;

-- ------------------------------------------------------------
-- Proprietari
-- ------------------------------------------------------------
CREATE TABLE proprietari (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome       VARCHAR(100) NOT NULL,
  cognome    VARCHAR(100) NOT NULL,
  telefono   VARCHAR(30)  NULL,
  email      VARCHAR(150) NULL,
  indirizzo  VARCHAR(255) NULL,
  note       TEXT         NULL,
  creato_il  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Cavalli
-- ------------------------------------------------------------
CREATE TABLE cavalli (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nome          VARCHAR(100) NOT NULL,
  razza         VARCHAR(100) NULL,
  sesso         ENUM('Maschio', 'Femmina') NOT NULL DEFAULT 'Maschio',
  data_nascita  DATE         NULL,
  mantello      VARCHAR(50)  NULL,
  microchip     VARCHAR(50)  NULL,
  peso_kg       DECIMAL(6,1) NULL,
  altezza_cm    SMALLINT UNSIGNED NULL,
  box_numero    VARCHAR(20)  NULL,
  note          TEXT         NULL,
  creato_il     TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Relazione cavalli <-> proprietari (un cavallo può avere più proprietari)
-- ------------------------------------------------------------
CREATE TABLE cavalli_proprietari (
  cavallo_id       INT UNSIGNED NOT NULL,
  proprietario_id  INT UNSIGNED NOT NULL,
  PRIMARY KEY (cavallo_id, proprietario_id),
  CONSTRAINT fk_cp_cavallo
    FOREIGN KEY (cavallo_id) REFERENCES cavalli (id) ON DELETE CASCADE,
  CONSTRAINT fk_cp_proprietario
    FOREIGN KEY (proprietario_id) REFERENCES proprietari (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- Scadenze (vaccini, maniscalco, dentista, sverminazioni...)
-- ------------------------------------------------------------
CREATE TABLE scadenze (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  cavallo_id     INT UNSIGNED NOT NULL,
  tipo           ENUM('Vaccino', 'Maniscalco', 'Dentista', 'Sverminazione', 'Altro') NOT NULL,
  descrizione    VARCHAR(255) NULL,
  data_ultimo    DATE         NULL,
  data_prossimo  DATE         NOT NULL,
  stato          ENUM('In Scadenza', 'Completata') NOT NULL DEFAULT 'In Scadenza',
  note           TEXT         NULL,
  creato_il      TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_scadenze_data (data_prossimo),
  CONSTRAINT fk_scadenze_cavallo
    FOREIGN KEY (cavallo_id) REFERENCES cavalli (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Dati di esempio (le date sono relative a oggi, così la demo
-- mostra sempre scadenze scadute, urgenti e future)
-- ============================================================

INSERT INTO proprietari (id, nome, cognome, telefono, email, indirizzo, note) VALUES
  (1, 'Marco', 'Rossi',   '3331234567', 'marco@example.com', 'Via Roma 10, Milano', NULL),
  (2, 'Laura', 'Bianchi', '3387654321', 'laura@example.com', 'Via Verdi 5, Torino', 'Preferisce essere contattata via email');

INSERT INTO cavalli (id, nome, razza, sesso, data_nascita, mantello, microchip, peso_kg, altezza_cm, box_numero, note) VALUES
  (1, 'Thunder', 'Anglo-Arabo',        'Maschio', '2018-03-12', 'Baio',    '380260000000001', 520.0, 162, 'A12', 'Sensibile agli zoccoli posteriori'),
  (2, 'Stella',  'Purosangue Inglese', 'Femmina', '2019-07-04', 'Sauro',   '380260000000002', 480.5, 158, 'B05', NULL),
  (3, 'Brezza',  'Haflinger',          'Femmina', '2016-05-20', 'Isabella', '380260000000003', 430.0, 145, 'C02', 'Ideale per la scuola');

INSERT INTO cavalli_proprietari (cavallo_id, proprietario_id) VALUES
  (1, 1),
  (2, 2),
  (3, 1),
  (3, 2);

INSERT INTO scadenze (cavallo_id, tipo, descrizione, data_ultimo, data_prossimo, stato, note) VALUES
  (1, 'Vaccino',       'Tetano + Influenza',   DATE_SUB(CURDATE(), INTERVAL 370 DAY), DATE_SUB(CURDATE(), INTERVAL 5 DAY),  'In Scadenza', NULL),
  (2, 'Dentista',      'Controllo denti',      DATE_SUB(CURDATE(), INTERVAL 180 DAY), DATE_ADD(CURDATE(), INTERVAL 3 DAY),  'In Scadenza', NULL),
  (1, 'Maniscalco',    'Rasatura e ferratura', DATE_SUB(CURDATE(), INTERVAL 40 DAY),  DATE_ADD(CURDATE(), INTERVAL 12 DAY), 'In Scadenza', 'Ferri anteriori'),
  (2, 'Vaccino',       'Tetano',               DATE_SUB(CURDATE(), INTERVAL 340 DAY), DATE_ADD(CURDATE(), INTERVAL 25 DAY), 'In Scadenza', NULL),
  (3, 'Sverminazione', 'Pastiglia generica',   DATE_SUB(CURDATE(), INTERVAL 80 DAY),  DATE_ADD(CURDATE(), INTERVAL 60 DAY), 'In Scadenza', NULL),
  (3, 'Maniscalco',    'Pareggio zoccoli',     DATE_SUB(CURDATE(), INTERVAL 50 DAY),  DATE_SUB(CURDATE(), INTERVAL 2 DAY),  'Completata',  NULL);
