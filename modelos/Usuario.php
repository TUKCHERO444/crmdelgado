<?php
/**
 * Usuario Model
 */
class Usuario {
    private $db;

    public function __construct(){
        $this->db = new Database();
    }

    // Get all users
    public function getUsuarios(){
        $this->db->query('SELECT * FROM usuario');
        return $this->db->resultSet();
    }

    // Login user
    public function login($nombre, $clave){
        $this->db->query('SELECT * FROM usuario WHERE nombre = :nombre AND clave = :clave');
        $this->db->bind(':nombre', $nombre);
        $this->db->bind(':clave', $clave); // In a real app, use password_verify
        return $this->db->single();
    }

    // Add user
    public function addUsuario($data){
        $this->db->query('INSERT INTO usuario (nombre, rol, clave) VALUES (:nombre, :rol, :clave)');
        $this->db->bind(':nombre', $data['nombre']);
        $this->db->bind(':rol', $data['rol']);
        $this->db->bind(':clave', $data['clave']);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }
}
