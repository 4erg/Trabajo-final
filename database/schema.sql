CREATE DATABASE IF NOT EXISTS tecnosoluciones_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tecnosoluciones_db;

DROP TABLE IF EXISTS proyectos;
DROP TABLE IF EXISTS clientes;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(30) NOT NULL DEFAULT 'usuario',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    ruc VARCHAR(20) NOT NULL,
    email VARCHAR(120) NOT NULL,
    telefono VARCHAR(30) NOT NULL,
    direccion VARCHAR(200) NOT NULL,
    estado ENUM('Activo','Inactivo') NOT NULL DEFAULT 'Activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE proyectos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    nombre VARCHAR(160) NOT NULL,
    descripcion TEXT NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    estado ENUM('Pendiente','En proceso','Finalizado','Cancelado') NOT NULL DEFAULT 'Pendiente',
    presupuesto DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_proyectos_clientes FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE CASCADE
);

INSERT INTO users (name, email, password, role) VALUES
('Administrador', 'admin@tecnosoluciones.com', '$2y$12$4ACgjZKS4nRrFIhqDRVKlOkUmqk3G6yCStUn3l5WcqMt9Uh3RjNsG', 'admin');

INSERT INTO clientes (nombre, ruc, email, telefono, direccion, estado) VALUES
('Comercial Andina S.A.C.', '20481234561', 'contacto@comercialandina.com', '987654321', 'Av. Los Próceres 120, Lima', 'Activo'),
('Inversiones Norte E.I.R.L.', '20651247895', 'admin@inversionesnorte.com', '956321478', 'Jr. Amazonas 450, Trujillo', 'Activo'),
('Servicios Globales Perú', '20587412366', 'ventas@globalesperu.com', '944778899', 'Av. Industrial 930, Arequipa', 'Activo'),
('Textiles Rivera S.A.C.', '20458963214', 'info@textilesrivera.com', '965874123', 'Calle Comercio 210, Huancayo', 'Activo'),
('Agroexportadora Sol Verde', '20669874125', 'operaciones@solverde.com', '978456123', 'Carretera Central Km 12, Tarma', 'Activo'),
('Clínica San Gabriel', '20145879632', 'sistemas@clinicasangabriel.com', '933221144', 'Av. Salud 555, Lima', 'Activo'),
('Distribuidora El Pacífico', '20556677889', 'gerencia@pacifico.com', '922334455', 'Av. Grau 760, Callao', 'Activo'),
('Constructora Horizonte', '20445566778', 'proyectos@horizonte.com', '977665544', 'Av. Ingeniería 840, Cusco', 'Inactivo');

INSERT INTO proyectos (cliente_id, nombre, descripcion, fecha_inicio, fecha_fin, estado, presupuesto) VALUES
(1, 'Sistema de facturación web', 'Desarrollo de módulo web para emisión y control de comprobantes.', '2026-01-10', '2026-03-15', 'Finalizado', 8500.00),
(2, 'Portal de inventario', 'Aplicación para control de almacén, productos y movimientos.', '2026-02-01', '2026-04-20', 'En proceso', 12600.00),
(3, 'CRM para ventas', 'Sistema de seguimiento de clientes, oportunidades y reportes comerciales.', '2026-02-15', '2026-05-30', 'En proceso', 15800.00),
(4, 'Sitio web corporativo', 'Diseño y desarrollo de sitio web responsive con panel administrativo.', '2026-03-03', '2026-04-10', 'Finalizado', 5200.00),
(5, 'Gestión de pedidos agrícolas', 'Sistema web para registrar pedidos, clientes y entregas.', '2026-03-20', '2026-06-25', 'Pendiente', 9800.00),
(6, 'Reporte médico PDF', 'Módulo de reportes PDF para pacientes, citas y atenciones.', '2026-04-01', '2026-06-30', 'En proceso', 11400.00),
(7, 'Control de distribución', 'Aplicación para rutas, transportistas y entregas de productos.', '2026-04-12', '2026-07-20', 'Pendiente', 13200.00),
(8, 'Mantenimiento de intranet', 'Actualización de módulos internos y mejora de seguridad.', '2026-05-05', '2026-06-18', 'Cancelado', 4100.00);
