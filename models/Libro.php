<?php
require_once __DIR__ . '/../config/database.php';

class Libro {
    private $conn;
    private $table = "libros";

    public function __construct() { $this->conn = (new Database())->getConnection(); }

    public function getAll() {
        $sql = "SELECT l.*, c.nombre_categoria FROM libros l
                INNER JOIN categorias c ON l.id_categoria = c.id_categoria";
        return $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM $this->table WHERE id_libro=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($titulo, $autor, $fecha, $idCat) {
        $stmt = $this->conn->prepare(
            "INSERT INTO $this->table (titulo,autor,fecha,id_categoria) VALUES (?,?,?,?)"
        );
        return $stmt->execute([$titulo, $autor, $fecha, $idCat]);
    }

    public function update($id, $titulo, $autor, $fecha, $idCat, $disponible) {
        $stmt = $this->conn->prepare(
            "UPDATE $this->table SET titulo=?, autor=?, fecha=?, id_categoria=?, disponible=? WHERE id_libro=?"
        );
        return $stmt->execute([$titulo, $autor, $fecha, $idCat, $disponible, $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM $this->table WHERE id_libro=?");
        return $stmt->execute([$id]);
    }
}
