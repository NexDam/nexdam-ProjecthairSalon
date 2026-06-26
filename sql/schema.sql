-- Database schema per Nexdam HairSalon
CREATE DATABASE IF NOT EXISTS nexdam_hairsalon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nexdam_hairsalon;

CREATE TABLE IF NOT EXISTS servizi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descrizione TEXT,
    prezzo DECIMAL(8,2) NOT NULL,
    durata_minuti INT NOT NULL DEFAULT 30,
    attivo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS parrucchieri (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    ruolo VARCHAR(100) DEFAULT 'Hair Stylist',
    foto VARCHAR(255) DEFAULT NULL,
    attivo TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS prenotazioni (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_cliente VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefono VARCHAR(30) NOT NULL,
    servizio_id INT NOT NULL,
    parrucchiere_id INT DEFAULT NULL,
    data_appuntamento DATE NOT NULL,
    ora_appuntamento TIME NOT NULL,
    note TEXT,
    stato ENUM('in_attesa','confermata','annullata') NOT NULL DEFAULT 'in_attesa',
    creato_il TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (servizio_id) REFERENCES servizi(id),
    FOREIGN KEY (parrucchiere_id) REFERENCES parrucchieri(id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS galleria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titolo VARCHAR(150) DEFAULT NULL,
    immagine VARCHAR(255) NOT NULL,
    creato_il TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Dati di esempio
INSERT INTO servizi (nome, descrizione, prezzo, durata_minuti) VALUES
('Taglio Donna', 'Taglio personalizzato con lavaggio e piega', 35.00, 45),
('Taglio Uomo', 'Taglio classico o moderno con rifinitura', 20.00, 30),
('Colore', 'Colorazione completa con prodotti professionali', 55.00, 90),
('Piega', 'Piega e styling per ogni occasione', 25.00, 30),
('Trattamento Cheratina', 'Trattamento ristrutturante anticrespo', 80.00, 120),
('Barba', 'Rifinitura e cura della barba', 15.00, 20);

INSERT INTO parrucchieri (nome, ruolo) VALUES
('Giulia Rossi', 'Senior Hair Stylist'),
('Marco Bianchi', 'Colorista'),
('Sara Verdi', 'Junior Stylist');

-- Password di default: admin123 (CAMBIARE in produzione)
-- Hash generato con password_hash('admin123', PASSWORD_BCRYPT)
INSERT INTO admin (username, password_hash) VALUES
('admin', '$2y$12$cvZ8X6IsTWjOwmzcUJRDKOrrCOOvT8i.zdQhfpAhbjcg1P2m6Cjse');
