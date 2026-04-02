<?php
/**
 * Lote Model
 */
class Lote {
    private $db;

    public function __construct(){
        $this->db = new Database();
    }

    // Get all lots
    public function getLotes(){
        $this->db->query('SELECT * FROM lote ORDER BY created_at DESC');
        return $this->db->resultSet();
    }

    // Get only available lots
    public function getLotesDisponibles(){
        $this->db->query("SELECT * FROM lote WHERE estado IN ('activo', 'disponible') ORDER BY proyecto ASC");
        return $this->db->resultSet();
    }

    // Add lot
    public function addLote($data){
        $this->db->query('INSERT INTO lote (proyecto, ubicacion, manzana, numero_lote, area, precio, moneda, estado, observaciones) 
                          VALUES (:proyecto, :ubicacion, :manzana, :numero_lote, :area, :precio, :moneda, :estado, :observaciones)');
        
        $this->db->bind(':proyecto', $data['proyecto']);
        $this->db->bind(':ubicacion', $data['ubicacion']);
        $this->db->bind(':manzana', $data['manzana']);
        $this->db->bind(':numero_lote', $data['numero_lote']);
        $this->db->bind(':area', $data['area']);
        $this->db->bind(':precio', $data['precio']);
        $this->db->bind(':moneda', $data['moneda']);
        $this->db->bind(':estado', $data['estado']);
        $this->db->bind(':observaciones', $data['observaciones']);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    // Get lot by ID
    public function getLoteById($id){
        $this->db->query('SELECT * FROM lote WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Update lot
    public function updateLote($data){
        $this->db->query('UPDATE lote SET proyecto = :proyecto, ubicacion = :ubicacion, manzana = :manzana, numero_lote = :numero_lote, 
                          area = :area, precio = :precio, moneda = :moneda, estado = :estado, observaciones = :observaciones WHERE id = :id');
        
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':proyecto', $data['proyecto']);
        $this->db->bind(':ubicacion', $data['ubicacion']);
        $this->db->bind(':manzana', $data['manzana']);
        $this->db->bind(':numero_lote', $data['numero_lote']);
        $this->db->bind(':area', $data['area']);
        $this->db->bind(':precio', $data['precio']);
        $this->db->bind(':moneda', $data['moneda']);
        $this->db->bind(':estado', $data['estado']);
        $this->db->bind(':observaciones', $data['observaciones']);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    // Update lot status
    public function updateStatus($id, $status){
        $this->db->query('UPDATE lote SET estado = :status WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }

    // Delete lot
    public function deleteLote($id){
        $this->db->query('DELETE FROM lote WHERE id = :id');
        $this->db->bind(':id', $id);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }
}
