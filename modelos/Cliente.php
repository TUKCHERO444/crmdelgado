<?php
/**
 * Cliente Model
 */
class Cliente {
    private $db;

    public function __construct(){
        $this->db = new Database();
    }

    // Get all clients
    public function getClientes(){
        $this->db->query('SELECT * FROM cliente ORDER BY created_at DESC');
        return $this->db->resultSet();
    }

    // Add client
    public function addCliente($data){
        $this->db->query('INSERT INTO cliente (dni, nombres, apellido_paterno, apellido_materno, telefono, correo, origen, presupuesto, tipo_compra, interes, observacion, estado) 
                          VALUES (:dni, :nombres, :apellido_paterno, :apellido_materno, :telefono, :correo, :origen, :presupuesto, :tipo_compra, :interes, :observacion, :estado)');
        
        // Bind values
        $this->db->bind(':dni', $data['dni']);
        $this->db->bind(':nombres', $data['nombres']);
        $this->db->bind(':apellido_paterno', $data['apellido_paterno']);
        $this->db->bind(':apellido_materno', $data['apellido_materno']);
        $this->db->bind(':telefono', $data['telefono']);
        $this->db->bind(':correo', $data['correo']);
        $this->db->bind(':origen', $data['origen']);
        $this->db->bind(':presupuesto', $data['presupuesto']);
        $this->db->bind(':tipo_compra', $data['tipo_compra']);
        $this->db->bind(':interes', $data['interes']);
        $this->db->bind(':observacion', $data['observacion'] !== '' ? $data['observacion'] : null);
        $this->db->bind(':estado', $data['estado']);

        // Execute
        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    // Get client by ID
    public function getClienteById($id){
        $this->db->query('SELECT * FROM cliente WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Update client
    public function updateCliente($data){
        $this->db->query('UPDATE cliente SET dni = :dni, nombres = :nombres, apellido_paterno = :apellido_paterno, apellido_materno = :apellido_materno, 
                          telefono = :telefono, correo = :correo, origen = :origen, presupuesto = :presupuesto, tipo_compra = :tipo_compra, 
                          interes = :interes, observacion = :observacion, estado = :estado WHERE id = :id');
        
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':dni', $data['dni']);
        $this->db->bind(':nombres', $data['nombres']);
        $this->db->bind(':apellido_paterno', $data['apellido_paterno']);
        $this->db->bind(':apellido_materno', $data['apellido_materno']);
        $this->db->bind(':telefono', $data['telefono']);
        $this->db->bind(':correo', $data['correo']);
        $this->db->bind(':origen', $data['origen']);
        $this->db->bind(':presupuesto', $data['presupuesto']);
        $this->db->bind(':tipo_compra', $data['tipo_compra']);
        $this->db->bind(':interes', $data['interes']);
        $this->db->bind(':observacion', $data['observacion'] !== '' ? $data['observacion'] : null);
        $this->db->bind(':estado', $data['estado']);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    // Delete client
    public function deleteCliente($id){
        $this->db->query('DELETE FROM cliente WHERE id = :id');
        $this->db->bind(':id', $id);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }
}
