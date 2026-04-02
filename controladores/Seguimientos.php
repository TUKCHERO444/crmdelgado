<?php
/**
 * Seguimientos Controller
 */
class Seguimientos extends Controller {
    private $seguimientoModel;

    private function normalizeDateTime($value, $default = null){
        $clean = trim((string)$value);
        if($clean === ''){
            return $default;
        }

        $timestamp = strtotime($clean);
        if($timestamp === false){
            return $default;
        }

        return date('Y-m-d H:i:s', $timestamp);
    }

    public function __construct(){
        session_start();
        if(!isset($_SESSION['user_id'])){
            header('location: ' . BASE_URL . 'usuarios/login');
            exit();
        }
        $this->seguimientoModel = $this->model('Seguimiento');
    }

    // List all tracking records
    public function index(){
        $seguimientos = $this->seguimientoModel->getSeguimientos();
        $data = [
            'seguimientos' => $seguimientos,
            'title' => 'Historial de Seguimientos'
        ];
        $this->view('seguimientos/index', $data);
    }

    // Add new tracking
    public function agregar($id_cliente = null){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id_cliente' => trim($_POST['id_cliente']),
                'tipo' => trim($_POST['tipo']),
                'comentario' => trim($_POST['comentario']),
                'fecha' => $this->normalizeDateTime($_POST['fecha'], date('Y-m-d H:i:s')),
                'proxima_accion' => trim($_POST['proxima_accion']),
                'fecha_proxima_accion' => $this->normalizeDateTime($_POST['fecha_proxima_accion'], date('Y-m-d H:i:s', strtotime('+1 day 09:00:00')))
            ];

            if($this->seguimientoModel->addSeguimiento($data)){
                header('location: ' . BASE_URL . 'clientes/ver/' . $data['id_cliente']);
            } else {
                die('Algo salió mal');
            }
        } else {
            $data = [
                'id_cliente' => $id_cliente,
                'title' => 'Nuevo Seguimiento'
            ];
            $this->view('seguimientos/agregar', $data);
        }
    }

    // Delete tracking record
    public function eliminar($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if($this->seguimientoModel->deleteSeguimiento($id)){
                header('location: ' . BASE_URL . 'seguimientos');
            } else {
                die('Algo salió mal al eliminar el seguimiento');
            }
        } else {
            header('location: ' . BASE_URL . 'seguimientos');
        }
    }
}
