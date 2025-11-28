<?php
require_once __DIR__ . '/../config/database.php';

class Prestamo {
    private $conn;
    private $table = "prestamos";

    public function __construct() { $this->conn = (new Database())->getConnection(); }

    public function getAll() {
        $sql = "SELECT p.*, u.nombre as usuario, l.titulo as libro
                FROM prestamos p
                JOIN usuarios u ON p.id_usuario = u.id_usuario
                JOIN libros l ON p.id_libro = l.id_libro";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM $this->table WHERE id_prestamo=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($idUsuario, $idLibro, $fechaPrestamo) {
        $stmt = $this->conn->prepare(
            "INSERT INTO $this->table (id_usuario, id_libro, fecha_prestamo) VALUES (?,?,?)"
        );
        return $stmt->execute([$idUsuario, $idLibro, $fechaPrestamo]);
    }

    public function update($id, $fechaDevolucion) {
        $stmt = $this->conn->prepare(
            "UPDATE $this->table SET fecha_devolucion=? WHERE id_prestamo=?"
        );
        return $stmt->execute([$fechaDevolucion, $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM $this->table WHERE id_prestamo=?");
        return $stmt->execute([$id]);
    }
}
