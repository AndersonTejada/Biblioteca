CREATE DATABASE biblioteca_db;
USE biblioteca_db;

CREATE TABLE categorias (
    id_categoria INT AUTO_INCREMENT PRIMARY KEY,
    nombre_categoria VARCHAR(100) NOT NULL
);

CREATE TABLE usuarios (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin','usuario') DEFAULT 'usuario'
);

CREATE TABLE libros (
    id_libro INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    autor VARCHAR(100),
    fecha DATE NOT NULL,
    id_categoria INT NOT NULL,
    disponible TINYINT(1) DEFAULT 1,
    FOREIGN KEY (id_categoria) REFERENCES categorias(id_categoria)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE prestamos (
    id_prestamo INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_libro INT NOT NULL,
    fecha_prestamo DATE NOT NULL,
    fecha_devolucion DATE,
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (id_libro) REFERENCES libros(id_libro)
        ON DELETE CASCADE ON UPDATE CASCADE
);


INSERT INTO categorias (nombre_categoria) VALUES
('Tecnología'),
('Ciencia Ficción'),
('Historia'),
('Programación'),
('Literatura');


INSERT INTO libros (titulo, autor, fecha, id_categoria, disponible)
VALUES
('Introducción a MySQL', 'Carlos Ruiz', '2024-01-15', 4, 1),
('El Viaje al Futuro', 'Laura Méndez', '2023-08-20', 2, 1),
('Historia del Mundo', 'Pedro Gómez', '2022-05-10', 3, 1);

INSERT INTO usuarios (nombre, email, password, rol)
VALUES
('Administrador', 'admin@biblioteca.com', '1234', 'admin'),
('Usuario Normal', 'user@biblioteca.com', '1234', 'usuario');

INSERT INTO prestamos (id_usuario, id_libro, fecha_prestamo)
VALUES (2, 1, '2024-11-27');


SELECT * FROM usuarios;
SELECT * FROM libros;


