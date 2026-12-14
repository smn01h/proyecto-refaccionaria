CREATE DATABASE IF NOT EXISTS catalogodb
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE catalogodb;

DROP TABLE IF EXISTS refacciones;
DROP TABLE IF EXISTS sistemas;

CREATE TABLE sistemas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL UNIQUE
);

CREATE TABLE refacciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    sistema_id INT NOT NULL,
    descripcion TEXT NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    existencias INT NOT NULL,
    CONSTRAINT fk_refacciones_sistema
        FOREIGN KEY (sistema_id) REFERENCES sistemas(id)
);

INSERT INTO sistemas (id, nombre) VALUES
(1, 'Frenos'),
(2, 'Suspensión'),
(3, 'Motor');

INSERT INTO refacciones (id, nombre, sistema_id, descripcion, precio, existencias) VALUES
(1, 'Balatas delanteras cerámicas', 1, 'Juego de cuatro piezas para auto compacto.', 680.00, 12),
(2, 'Disco de freno ventilado', 1, 'Disco de 256 mm, se vende por pieza.', 540.00, 6),
(3, 'Líquido de frenos DOT 4', 1, 'Botella de 350 ml.', 120.00, 30),
(4, 'Amortiguador delantero', 2, 'Amortiguador de gas para lado izquierdo o derecho.', 950.00, 4),
(5, 'Rótula inferior', 2, 'Incluye tuerca y chaveta.', 310.00, 0),
(6, 'Bujía de iridio', 3, 'Vida útil aproximada de 100 000 km.', 165.00, 40),
(7, 'Filtro de aceite', 3, 'Compatible con motores de 1.6 litros.', 95.00, 25),
(8, 'Kit de distribución', 3, 'Incluye banda y tensor.', 1450.00, 3);
