CREATE DATABASE IF NOT EXISTS organizador
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE organizador;

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(60) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  creado_en DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  color VARCHAR(7) NOT NULL DEFAULT '#4caf50'
);

CREATE TABLE items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL,
  categoria_id INT NOT NULL,
  titulo VARCHAR(120) NOT NULL,
  descripcion TEXT,
  fecha_vencimiento DATE NOT NULL,
  monto DECIMAL(10,2) NULL,
  completado TINYINT(1) NOT NULL DEFAULT 0,
  fecha_completado DATETIME NULL,
  creado_en DATETIME DEFAULT CURRENT_TIMESTAMP,
  deleted_at DATETIME NULL,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
  FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

CREATE TABLE jardin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  usuario_id INT NOT NULL UNIQUE,
  agua INT NOT NULL DEFAULT 0,
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

CREATE TABLE historial_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  item_id INT NOT NULL,
  usuario_id INT NOT NULL,
  accion VARCHAR(20) NOT NULL,
  detalle TEXT,
  fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (item_id) REFERENCES items(id),
  FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

INSERT INTO categorias (nombre, color) VALUES
  ('Tarea', '#4caf50'), ('Pago', '#e53935'),
  ('Servicio', '#fb8c00'), ('Evento', '#1e88e5'),
  ('Cumpleaños', '#ec407a'), ('Examen', '#ab47bc'),
  ('Deporte', '#26a69a'), ('Importante', '#fdd835');