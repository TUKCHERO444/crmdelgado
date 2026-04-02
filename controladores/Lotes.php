<?php
/**
 * Lotes Controller
 */
class Lotes extends Controller {
    private $loteModel;

    public function __construct(){
        session_start();
        if(!isset($_SESSION['user_id'])){
            header('location: ' . BASE_URL . 'usuarios/login');
            exit();
        }
        $this->loteModel = $this->model('Lote');
    }

    // List all lots
    public function index(){
        $lotes = $this->loteModel->getLotes();
        $data = [
            'lotes' => $lotes,
            'title' => 'Gestión de Lotes'
        ];
        $this->view('lotes/index', $data);
    }

    // Add new lot
    public function agregar(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'proyecto' => trim($_POST['proyecto']),
                'ubicacion' => trim($_POST['ubicacion']),
                'manzana' => trim($_POST['manzana']),
                'numero_lote' => trim($_POST['numero_lote']),
                'area' => trim($_POST['area']),
                'precio' => trim($_POST['precio']),
                'moneda' => trim($_POST['moneda']),
                'estado' => 'activo',
                'observaciones' => trim($_POST['observaciones'])
            ];

            if($this->loteModel->addLote($data)){
                header('location: ' . BASE_URL . 'lotes');
            } else {
                die('Algo salió mal');
            }
        } else {
            $this->view('lotes/agregar', ['title' => 'Nuevo Lote']);
        }
    }

    // Edit lot
    public function editar($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id' => $id,
                'proyecto' => trim($_POST['proyecto']),
                'ubicacion' => trim($_POST['ubicacion']),
                'manzana' => trim($_POST['manzana']),
                'numero_lote' => trim($_POST['numero_lote']),
                'area' => trim($_POST['area']),
                'precio' => trim($_POST['precio']),
                'moneda' => trim($_POST['moneda']),
                'estado' => trim($_POST['estado']),
                'observaciones' => trim($_POST['observaciones'])
            ];

            if($this->loteModel->updateLote($data)){
                header('location: ' . BASE_URL . 'lotes');
            } else {
                die('Algo salió mal');
            }
        } else {
            // Get existing lot
            $lote = $this->loteModel->getLoteById($id);
            $data = [
                'id' => $id,
                'lote' => $lote,
                'title' => 'Editar Lote'
            ];
            $this->view('lotes/editar', $data);
        }
    }

    // View lot detail
    public function ver($id){
        $lote = $this->loteModel->getLoteById($id);
        $data = [
            'lote' => $lote,
            'title' => 'Detalle del Lote'
        ];
        $this->view('lotes/ver', $data);
    }

    // Delete lot
    public function eliminar($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            if($this->loteModel->deleteLote($id)){
                header('location: ' . BASE_URL . 'lotes');
            } else {
                die('Algo salió mal');
            }
        } else {
            header('location: ' . BASE_URL . 'lotes');
        }
    }
}
