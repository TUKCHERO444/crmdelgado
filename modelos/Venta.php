<?php
/**
 * Venta Model
 */
class Venta {
    private $db;

    public function __construct(){
        $this->db = new Database();
    }

    // Get all sales with related data
    public function getVentas(){
        $this->db->query('SELECT v.*, c.nombres, c.apellido_paterno, l.proyecto, l.numero_lote, l.manzana 
                          FROM venta v 
                          JOIN cliente c ON v.id_cliente = c.id 
                          JOIN lote l ON v.id_lote = l.id 
                          ORDER BY v.fecha_venta DESC');
        return $this->db->resultSet();
    }

    // Add sale
    public function addVenta($data){
        $this->db->query('INSERT INTO venta (id_cliente, id_lote, tipo_pago, monto_total, moneda, cuota_inicial, asesor) 
                          VALUES (:id_cliente, :id_lote, :tipo_pago, :monto_total, :moneda, :cuota_inicial, :asesor)');
        
        $this->db->bind(':id_cliente', $data['id_cliente']);
        $this->db->bind(':id_lote', $data['id_lote']);
        $this->db->bind(':tipo_pago', $data['tipo_pago']);
        $this->db->bind(':monto_total', $data['monto_total']);
        $this->db->bind(':moneda', $data['moneda']);
        $this->db->bind(':cuota_inicial', $data['cuota_inicial']);
        $this->db->bind(':asesor', $data['asesor']);

        if($this->db->execute()){
            return true;
        } else {
            return false;
        }
    }

    // Get sale by ID
    public function getVentaById($id){
        $this->db->query('SELECT v.*, c.nombres, c.apellido_paterno, c.dni, l.proyecto, l.numero_lote, l.manzana, l.ubicacion 
                          FROM venta v 
                          JOIN cliente c ON v.id_cliente = c.id 
                          JOIN lote l ON v.id_lote = l.id 
                          WHERE v.id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Delete sale
    public function deleteVenta($id){
        $this->db->query('DELETE FROM venta WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }
}
