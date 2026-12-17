-- Muzej koda: struktura baze
-- Tabele se prave samo ako ne postoje, pa se skripta može pokrenuti više puta.

CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    email       VARCHAR(255)  NOT NULL UNIQUE,
    password    VARCHAR(255)  NOT NULL,
    role        ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS programs (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title        VARCHAR(150)  NOT NULL,
    description  TEXT          NULL,
    starts_at    DATETIME      NOT NULL,
    capacity     INT UNSIGNED  NOT NULL,
    created_at   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS reservations (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    program_id        INT UNSIGNED  NOT NULL,
    name              VARCHAR(100)  NOT NULL,
    email             VARCHAR(255)  NOT NULL,
    tickets           TINYINT UNSIGNED NOT NULL DEFAULT 1,
    note              TEXT          NULL,
    status            ENUM('active', 'cancelled') NOT NULL DEFAULT 'active',
    reminder_sent_at  DATETIME      NULL,
    created_at        TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_reservations_program
        FOREIGN KEY (program_id) REFERENCES programs(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS messages (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    email       VARCHAR(255)  NOT NULL,
    subject     VARCHAR(150)  NULL,
    body        TEXT          NOT NULL,
    is_read     BOOLEAN       NOT NULL DEFAULT FALSE,
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO users (name, email, password, role) VALUES
('Admin', 'admin@admin.com', '$2y$10$bwxAY3PBZIM0TBQE7MieM.0Q7ll.7MN.XF7nm2/HrBr0/yjcaQZJO', 'admin');


INSERT INTO programs (title, description, starts_at, capacity) VALUES
('Vođeni obilazak: Prvi računari', 'Od ENIAC-a do Commodore 64. Obilazak s vodičem kroz stalnu postavku.', TIMESTAMP(CURDATE() + INTERVAL 3 DAY, '10:00:00'), 20),
('Radionica: Uvod u PHP', 'Napravi svoju prvu dinamičku web stranicu. Laptop nije potreban.', TIMESTAMP(CURDATE() + INTERVAL 3 DAY, '14:00:00'), 12),
('Retro gaming večer', 'Igraj klasike na originalnim konzolama iz 80-ih i 90-ih.', TIMESTAMP(CURDATE() + INTERVAL 7 DAY, '18:00:00'), 30),
('Historija interneta', 'Predavanje: od ARPANET-a do društvenih mreža.', TIMESTAMP(CURDATE() + INTERVAL 14 DAY, '11:00:00'), 40),
('Radionica: HTML i CSS za djecu', 'Prva web stranica za djecu od 10 do 14 godina.', TIMESTAMP(CURDATE() + INTERVAL 21 DAY, '10:00:00'), 15);