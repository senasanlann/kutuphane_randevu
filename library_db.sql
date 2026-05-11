DROP TABLE IF EXISTS reservations;

CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(100) NOT NULL,
    user_surname VARCHAR(100) NOT NULL,
    start_time DATETIME NOT NULL,
    duration_minutes INT,
    table_number VARCHAR(10),
    entry_code VARCHAR(10) UNIQUE,
    -- Çakışma kontrolü PHP tarafında yapıldığı için bu UNIQUE KEY kaldırılabilir, 
    -- ancak bu haliyle de sorun çıkarmaz.
    UNIQUE KEY uniqque_reservation (table_number, start_time) 
);

-- ÖRNEK VERİLER (İsteğe bağlı, test için eklenebilir)
INSERT INTO reservations (user_name, user_surname, table_number, start_time, duration_minutes, entry_code)
VALUES ('Ahmet', 'Yilmaz', 'Tekli_01', '2025-10-05 14:00:00', 60, 'ABC12345');

INSERT INTO reservations (user_name, user_surname, table_number, start_time, duration_minutes, entry_code)
VALUES ('Ayşe', 'Kaya', 'Grup_A', '2025-10-06 10:30:00', 120, 'XYZ67890');