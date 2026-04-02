<?php
/**
 * Clientes Controller
 */
class Clientes extends Controller {
    private $clienteModel;
    private $seguimientoModel;

    public function __construct(){
        session_start();
        if(!isset($_SESSION['user_id'])){
            header('location: ' . BASE_URL . 'usuarios/login');
            exit();
        }
        $this->clienteModel = $this->model('Cliente');
        $this->seguimientoModel = $this->model('Seguimiento');
    }

    // List all clients
    public function index(){
        $clientes = $this->clienteModel->getClientes();
        $data = [
            'clientes' => $clientes,
            'title' => 'Gestión de Clientes'
        ];
        
        // Check for flash messages
        if(isset($_SESSION['client_error'])){
            $data['error'] = $_SESSION['client_error'];
            unset($_SESSION['client_error']);
        }

        $this->view('clientes/index', $data);
    }

    // Show single client details
    public function ver($id){
        $cliente = $this->clienteModel->getClienteById($id);
        $seguimientos = $this->seguimientoModel->getSeguimientosByCliente($id);
        $data = [
            'cliente' => $cliente,
            'seguimientos' => $seguimientos,
            'title' => 'Detalle del Cliente'
        ];
        $this->view('clientes/ver', $data);
    }

    // Add new client (handling POST)
    public function agregar(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            // Sanitize POST data
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'dni' => trim($_POST['dni']),
                'nombres' => trim($_POST['nombres']),
                'apellido_paterno' => trim($_POST['apellido_paterno']),
                'apellido_materno' => trim($_POST['apellido_materno']),
                'telefono' => trim($_POST['telefono']),
                'correo' => trim($_POST['correo']),
                'origen' => !empty(trim($_POST['origen'])) ? trim($_POST['origen']) : 'captacion',
                'presupuesto' => trim($_POST['presupuesto']),
                'tipo_compra' => trim($_POST['tipo_compra']),
                'interes' => trim($_POST['interes']),
                'observacion' => trim($_POST['observacion']),
                'estado' => 'activo',
                'title' => 'Nuevo Cliente'
            ];

            // Validations
            if(strlen($data['dni']) !== 8){
                $data['error'] = 'El DNI debe tener exactamente 8 dígitos.';
                $this->view('clientes/agregar', $data);
                return;
            }

            if(!empty($data['correo']) && !filter_var($data['correo'], FILTER_VALIDATE_EMAIL)){
                $data['error'] = 'El formato del correo electrónico es inválido.';
                $this->view('clientes/agregar', $data);
                return;
            }

            if($this->clienteModel->addCliente($data)){
                header('location: ' . BASE_URL . 'clientes');
            } else {
                die('Algo salió mal');
            }
        } else {
            $this->view('clientes/agregar', ['title' => 'Nuevo Cliente']);
        }
    }

    // Edit client
    public function editar($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'dni' => trim($_POST['dni']),
                'nombres' => trim($_POST['nombres']),
                'apellido_paterno' => trim($_POST['apellido_paterno']),
                'apellido_materno' => trim($_POST['apellido_materno']),
                'telefono' => trim($_POST['telefono']),
                'correo' => trim($_POST['correo']),
                'origen' => trim($_POST['origen']),
                'presupuesto' => trim($_POST['presupuesto']),
                'tipo_compra' => trim($_POST['tipo_compra']),
                'interes' => trim($_POST['interes']),
                'observacion' => trim($_POST['observacion']),
                'estado' => trim($_POST['estado'])
            ];

            if(strlen($data['dni']) !== 8){
                $data['error'] = 'El DNI debe tener exactamente 8 dígitos.';
                $data['title'] = 'Editar Cliente';
                $data['cliente'] = (object)$data;
                $this->view('clientes/editar', $data);
                return;
            }

            if(!empty($data['correo']) && !filter_var($data['correo'], FILTER_VALIDATE_EMAIL)){
                $data['error'] = 'El formato del correo electrónico es inválido.';
                $data['title'] = 'Editar Cliente';
                $data['cliente'] = (object)$data;
                $this->view('clientes/editar', $data);
                return;
            }

            if($this->clienteModel->updateCliente($data)){
                header('location: ' . BASE_URL . 'clientes/ver/' . $id);
            } else {
                die('Algo salió mal');
            }
        } else {
            $cliente = $this->clienteModel->getClienteById($id);
            if(!$cliente){
                header('location: ' . BASE_URL . 'clientes');
                return;
            }

            $data = [
                'cliente' => $cliente,
                'title' => 'Editar Cliente'
            ];
            $this->view('clientes/editar', $data);
        }
    }

    // Delete client
    public function eliminar($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            try {
                // First delete related trackings (safe)
                $this->db = new Database(); // Accessing DB directly for cascade or use model
                $this->db->query('DELETE FROM seguimiento WHERE id_cliente = :id');
                $this->db->bind(':id', $id);
                $this->db->execute();

                if($this->clienteModel->deleteCliente($id)){
                    header('location: ' . BASE_URL . 'clientes');
                } else {
                    $_SESSION['client_error'] = 'Algo salió mal al eliminar el cliente';
                    header('location: ' . BASE_URL . 'clientes');
                }
            } catch (PDOException $e) {
                if ($e->getCode() == '23000') {
                    $_SESSION['client_error'] = 'No se puede eliminar el cliente porque tiene ventas registradas. Elimine primero la venta vinculada.';
                } else {
                    $_SESSION['client_error'] = 'Error de base de datos: ' . $e->getMessage();
                }
                header('location: ' . BASE_URL . 'clientes');
            }
        } else {
            header('location: ' . BASE_URL . 'clientes');
        }
    }
}
