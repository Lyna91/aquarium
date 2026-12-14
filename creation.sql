SET NAMES utf8mb4;

CREATE TABLE bac (
    id_bac INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL UNIQUE,
    volume_litres INT NOT NULL CHECK (volume_litres > 0),
    date_mise_en_eau DATE NOT NULL
);

CREATE TABLE espece (
    id_espece INT AUTO_INCREMENT PRIMARY KEY,
    nom_commun VARCHAR(100) NOT NULL,
    nom_scientifique VARCHAR(150) NOT NULL UNIQUE,
    photo VARCHAR (255) NULL
);

CREATE TABLE heberge (
    id_bac INT NOT NULL,
    id_espece INT NOT NULL,
    nombre_individus INT NOT NULL CHECK (nombre_individus > 0),
    FOREIGN KEY (id_bac) REFERENCES bac(id_bac) ON DELETE RESTRICT,
    FOREIGN KEY (id_espece) REFERENCES espece(id_espece) ON DELETE RESTRICT,
    PRIMARY KEY (id_bac, id_espece)
);

CREATE TABLE photo (
    id_photo INT AUTO_INCREMENT PRIMARY KEY,
    chemin VARCHAR(255) NOT NULL,
    texte_alternatif VARCHAR(255) NOT NULL,
    id_bac INT NOT NULL,
    FOREIGN KEY (id_bac) REFERENCES bac(id_bac) ON DELETE RESTRICT
);

CREATE TABLE releve (
    id_releve INT AUTO_INCREMENT PRIMARY KEY,
    date_releve DATETIME NOT NULL,
    temperature DECIMAL(4,1) NOT NULL CHECK  (temperature BETWEEN 0 AND 40),
    ph DECIMAL(3,1) NOT NULL CHECK (ph BETWEEN 0 AND 14),
    nitrites DECIMAL(5,2) NOT NULL CHECK (nitrites >= 0),
    nitrates DECIMAL(5,1) NOT NULL CHECK (nitrates >= 0),
    id_bac INT NOT NULL,
    FOREIGN KEY (id_bac) REFERENCES bac(id_bac) ON DELETE RESTRICT
);

INSERT INTO bac (nom, volume_litres, date_mise_en_eau) VALUES
('Bac amazonien', 1000, '2026-02-01'),
('Bac bureau', 140, '2026-06-21');

INSERT INTO espece (nom_commun, nom_scientifique, photo) VALUES
('Pléco zèbre L046', 'Hypancistrus zebra', 'images/especes/pleco-zebre-l046.jpg'),
('Corydoras Sterbai', 'Corydoras sterbai', 'images/especes/corydoras-sterbai.jpg'),
('Néon vert', 'Paracheirodon simulans', 'images/especes/neon-vert.jpg'),
('Crevette Amano', 'Caridina multidentata', 'images/especes/crevette-amano.jpg'),
('Corydoras Julii', 'Corydoras julii', 'images/especes/corydoras-julii.jpg'),
('Barbus cerise', 'Puntius titteya', 'images/especes/barbus-cerise.jpg'),
('Oeil bleu néon rouge', 'Pseudomugil luminatus', 'images/especes/oeil-bleu-neon-rouge.jpg'),
('Crevette blue dream', 'Neocaridina davidi', 'images/especes/crevette-blue-dream.jpg'),
('Pléco L236', 'Hypancistrus sp. l236', 'images/especes/pleco-l236.jpg'),
('Loche papillon', 'Sewellia lineolata', 'images/especes/loche-papillon.jpg');

INSERT INTO heberge (id_bac, id_espece, nombre_individus) VALUES
(1, 1, 2),
(1, 2, 9),
(1, 3, 35),
(1, 4, 10),
(2, 5, 7),
(2, 6, 10),
(2, 7, 4),
(2, 8, 1),
(2, 4, 2),
(2, 9, 2),
(1, 10, 15);

INSERT INTO photo (chemin, texte_alternatif, id_bac) VALUES
('images/bacs/bac-amazonien.jpg', 'Vue de face du bac amazonien de 1000 litres', 1),
('images/bacs/bac-bureau.jpg', 'Vue de face du bac bureau de 140 litres', 2);

INSERT INTO releve (date_releve, temperature, ph, nitrites, nitrates, id_bac) VALUES
('2026-10-05 18:30:00', 27.1, 6.8, 0.00, 10.0, 1),
('2026-10-12 19:00:00', 27.0, 6.7, 0.00, 12.5, 1),
('2026-10-19 18:45:00', 27.2, 6.7, 0.00, 15.0, 1),
('2026-10-26 18:30:00', 26.9, 6.8, 0.00, 10.0, 1),
('2026-11-02 19:15:00', 27.0, 6.6, 0.00, 12.5, 1),
('2026-11-09 18:30:00', 27.3, 6.7, 0.00, 17.5, 1),
('2026-11-16 18:45:00', 27.1, 6.8, 0.00, 10.0, 1),
('2026-11-23 19:00:00', 26.8, 6.7, 0.00, 12.5, 1),
('2026-11-30 18:30:00', 27.0, 6.6, 0.00, 15.0, 1),
('2026-12-07 18:45:00', 27.2, 6.7, 0.00, 10.0, 1),
('2026-10-05 18:40:00', 25.2, 7.2, 0.00, 15.0, 2),
('2026-10-12 19:10:00', 25.0, 7.1, 0.00, 20.0, 2),
('2026-10-19 18:55:00', 25.3, 7.2, 0.05, 25.0, 2),
('2026-10-26 18:40:00', 25.1, 7.3, 0.00, 15.0, 2),
('2026-11-02 19:25:00', 24.9, 7.2, 0.00, 20.0, 2),
('2026-11-09 18:40:00', 25.4, 7.1, 0.00, 22.5, 2),
('2026-11-16 18:55:00', 25.2, 7.2, 0.00, 15.0, 2),
('2026-11-23 19:10:00', 25.0, 7.0, 0.00, 20.0, 2),
('2026-11-30 18:40:00', 25.1, 7.2, 0.00, 25.0, 2),
('2026-12-07 18:55:00', 25.3, 7.1, 0.00, 15.0, 2);

