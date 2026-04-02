<?php
/**
 * Seguimiento Model
 */
class Seguimiento {
    private $db;

    public function __construct(){
        $this->db = new Database();
    }

    // Get trackings with client data
    public function getSeguimientos(){
        $this->db->query('SELECT s.*, c.nombres, c.apellido_paterno 
                          FROM seguimiento s 
                          JOIN cliente c ON s.id_cliente = c.id 
                          ORDER BY s.fecha DESC');
        return $this->db->resultSet();
    }

    // Add tracking
    public function addSeguimiento($data){
        $this->db->query('INSERT INTO seguimiento (id_cliente, tipo, comentario, fecha, proxima_accion, fecha_proxima_accion) 
                          VALUES (:id_cliente, :tipo, :comentario, :fecha, :proxima_accion, :fecha_proxima_accion)');
        
        $this->db->bind(':id_cliente', $data['id_cliente']);
        $this->db->bind(':tipo', $data['tipo']);
        $this->db->bind(':comentario', $data['comentario']);
        $this->db->bind(':fecha', $data['fecha']);
        $this->db->bind(':proxima_accion', $data['proxima_accion']);
        $this->db->bind(':fecha_proxima_accion', $data['fecha_proxima_accion']);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    // Get tracking by ID
    public function getSeguimientoById($id){
        $this->db->query('SELECT * FROM seguimiento WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Get tracking by client
    public function getSeguimientosByCliente($id_cliente){
        $this->db->query('SELECT * FROM seguimiento WHERE id_cliente = :id_cliente ORDER BY fecha DESC');
        $this->db->bind(':id_cliente', $id_cliente);
        return $this->db->resultSet();
    }

    // Delete tracking record
    public function deleteSeguimiento($id){
        $this->db->query('DELETE FROM seguimiento WHERE id = :id');
        $this->db->bind(':id', $id);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }
}
