<?php
require_once __DIR__ . '/../config/database.php';

class Usuario {
    private $conn;
    private $table = "usuarios";
    
    public function __construct() { $this->conn = (new Database())->getConnection(); }

    public function getAll() {
        return $this->conn->query("SELECT * FROM $this->table")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM $this->table WHERE id_usuario=?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($nombre, $email, $password, $rol="usuario") {
        $passHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("INSERT INTO $this->table(nombre,email,password,rol) VALUES (?,?,?,?)");
        return $stmt->execute([$nombre, $email, $passHash, $rol]);
    }

    public function update($id, $nombre, $email, $rol) {
        $stmt = $this->conn->prepare("UPDATE $this->table SET nombre=?, email=?, rol=? WHERE id_usuario=?");
        return $stmt->execute([$nombre, $email, $rol, $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM $this->table WHERE id_usuario=?");
        return $stmt->execute([$id]);
    }
}
