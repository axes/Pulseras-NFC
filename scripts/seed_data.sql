USE pulseras_nfc;

-- --------------------------------------------
-- Limpieza previa (para re-seed)
-- --------------------------------------------
DELETE FROM visitas;
DELETE FROM fichas;
DELETE FROM pre_registros;

-- --------------------------------------------
-- Fichas (niños)
-- tutor_username debe coincidir con usuarios hardcodeados
-- --------------------------------------------

INSERT INTO fichas
(id, full_name, birthdate, emergency_phone, contact_name, relationship, allergies, notes, tutor_username)
VALUES
('nfc_A1b2C3d4', 'Gaspar Villablanca', '2019-05-10', '912345678', 'Gino Villablanca', 'Padre', 'Maní', 'Avisar de inmediato ante fiebre', 'tutor1'),
('nfc_E5f6G7h8', 'Emilia Rojas', '2018-11-22', '987654321', 'Carolina Rojas', 'Madre', NULL, 'Asma leve, inhalador', 'tutor1'),
('nfc_I9j0K1l2', 'Matías Soto', '2017-02-03', '998877665', 'Andrés Soto', 'Padre', 'Lácteos', 'Evitar lácteos', 'tutor2'),
('nfc_M3n4O5p6', 'Antonia Pérez', '2020-08-15', '955223344', 'Valentina Pérez', 'Madre', NULL, 'Sin observaciones', 'tutor2'),
('nfc_Q7r8S9t0', 'Benjamín Díaz', '2016-12-01', '966554433', 'Javier Díaz', 'Tío', 'Picaduras', 'Porta epipen', 'tutor1');

-- --------------------------------------------
-- Visitas dummy
-- --------------------------------------------

INSERT INTO visitas (ficha_id, visited_at, ip, user_agent, referer, is_mobile)
VALUES
('nfc_A1b2C3d4', NOW() - INTERVAL 1 DAY, '190.45.11.23', 'Mozilla/5.0', 'direct', 0),
('nfc_A1b2C3d4', NOW() - INTERVAL 2 DAY, '190.45.33.19', 'Mozilla/5.0', 'direct', 1),
('nfc_E5f6G7h8', NOW() - INTERVAL 3 DAY, '186.67.22.90', 'Mozilla/5.0', 'direct', 1),
('nfc_I9j0K1l2', NOW() - INTERVAL 1 DAY, '181.72.10.44', 'Mozilla/5.0', 'direct', 0),
('nfc_Q7r8S9t0', NOW(), '200.12.88.101', 'Mozilla/5.0', 'direct', 1);

-- --------------------------------------------
-- Pre-registros
-- --------------------------------------------

INSERT INTO pre_registros (name, email, phone, comuna)
VALUES
('María González', 'maria@gmail.com', '987654321', 'Providencia'),
('Pedro Ramírez', 'pedro@gmail.com', '912223334', 'Maipú');
