<?php
/**
 * Ventas Controller
 */
class Ventas extends Controller {
    private $ventaModel;
    private $clienteModel;
    private $loteModel;

    public function __construct(){
        session_start();
        if(!isset($_SESSION['user_id'])){
            header('location: ' . BASE_URL . 'usuarios/login');
            exit();
        }
        $this->ventaModel = $this->model('Venta');
        $this->clienteModel = $this->model('Cliente');
        $this->loteModel = $this->model('Lote');
    }

    // List all sales
    public function index(){
        $ventas = $this->ventaModel->getVentas();
        $data = [
            'ventas' => $ventas,
            'title' => 'Gestión de Ventas'
        ];
        $this->view('ventas/index', $data);
    }

    // Add new sale
    public function agregar($preselected_lote_id = null){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $data = [
                'id_cliente' => trim($_POST['id_cliente']),
                'id_lote' => trim($_POST['id_lote']),
                'tipo_pago' => trim($_POST['tipo_pago']),
                'monto_total' => trim($_POST['monto_total']),
                'moneda' => trim($_POST['moneda']),
                'cuota_inicial' => trim($_POST['cuota_inicial']),
                'asesor' => trim($_POST['asesor']),
                'selected_cliente_id' => trim($_POST['id_cliente']),
                'selected_lote_id' => trim($_POST['id_lote'])
            ];

            if(empty($data['id_cliente']) || empty($data['id_lote'])){
                $clientes = $this->clienteModel->getClientes();
                $lotes = $this->loteModel->getLotesDisponibles();
                $data['clientes'] = $clientes;
                $data['lotes'] = $lotes;
                $data['title'] = 'Registrar Venta';
                $data['error'] = 'Error: Debe seleccionar un cliente y un lote validos.';
                $this->view('ventas/agregar', $data);
                return;
            }

            // Validation: cuota_inicial cannot be greater than monto_total
            if($data['cuota_inicial'] > $data['monto_total']){
                $clientes = $this->clienteModel->getClientes();
                $lotes = $this->loteModel->getLotesDisponibles();
                $data['clientes'] = $clientes;
                $data['lotes'] = $lotes;
                $data['title'] = 'Registrar Venta';
                $data['error'] = 'Error: La cuota inicial no puede ser superior al monto total.';
                $this->view('ventas/agregar', $data);
                return;
            }

            // Server-side check: Ensure lot is still available
            $lote = $this->loteModel->getLoteById($data['id_lote']);
            if(!$lote || ($lote->estado != 'activo' && $lote->estado != 'disponible')) {
                $clientes = $this->clienteModel->getClientes();
                $lotes = $this->loteModel->getLotesDisponibles();
                $data['clientes'] = $clientes;
                $data['lotes'] = $lotes;
                $data['title'] = 'Registrar Venta';
                $data['error'] = 'Error: Esta propiedad ya ha sido vendida y no está disponible.';
                $this->view('ventas/agregar', $data);
                return;
            }

            if($this->ventaModel->addVenta($data)){
                $this->loteModel->updateStatus($data['id_lote'], 'vendido');
                header('location: ' . BASE_URL . 'ventas');
            } else {
                die('Algo salió mal');
            }
        } else {
            $clientes = $this->clienteModel->getClientes();
            $lotes = $this->loteModel->getLotesDisponibles(); // Only show available ones
            $data = [
                'clientes' => $clientes,
                'lotes' => $lotes,
                'preselected_lote_id' => $preselected_lote_id,
                'selected_cliente_id' => '',
                'selected_lote_id' => $preselected_lote_id ?: '',
                'title' => 'Registrar Venta'
            ];
            $this->view('ventas/agregar', $data);
        }
    }
    // View sale detail
    public function ver($id){
        $venta = $this->ventaModel->getVentaById($id);
        $data = [
            'venta' => $venta,
            'title' => 'Detalle de Venta'
        ];
        $this->view('ventas/ver', $data);
    }

    // Annul/Delete Sale
    public function eliminar($id){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            // Get sale to know which lot to free
            $venta = $this->ventaModel->getVentaById($id);
            if($venta){
                if($this->ventaModel->deleteVenta($id)){
                    $this->loteModel->updateStatus($venta->id_lote, 'activo');
                    header('location: ' . BASE_URL . 'ventas');
                } else {
                    die('Algo salió mal al eliminar la venta');
                }
            } else {
                header('location: ' . BASE_URL . 'ventas');
            }
        } else {
            header('location: ' . BASE_URL . 'ventas');
        }
    }
}
