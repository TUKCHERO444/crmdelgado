<?php
/**
 * Home/Dashboard Controller
 */
class Home extends Controller {
    
    private $clienteModel;
    private $loteModel;
    private $ventaModel;
    private $seguimientoModel;

    public function __construct(){
        // Ensure user is logged in
        session_start();
        if(!isset($_SESSION['user_id'])){
            header('location: ' . BASE_URL . 'usuarios/login');
            exit();
        }

        // Load models
        $this->clienteModel = $this->model('Cliente');
        $this->loteModel = $this->model('Lote');
        $this->ventaModel = $this->model('Venta');
        $this->seguimientoModel = $this->model('Seguimiento');
    }

    public function index(){
        $clientes = $this->clienteModel->getClientes();
        $ventas = $this->ventaModel->getVentas();
        $lotes = $this->loteModel->getLotes();
        $seguimientos = $this->seguimientoModel->getSeguimientos();

        // Calculate stats
        $totalVentas = 0;
        foreach($ventas as $venta) {
            $totalVentas += $venta->monto_total;
        }

        $lotesVendidos = count($ventas);
        $lotesDisponibles = 0;
        foreach($lotes as $lote) {
            if($lote->estado == 'activo') $lotesDisponibles++;
        }

        // Pending tasks (upcoming actions)
        $tasks = [];
        $now = date('Y-m-d H:i:s');
        foreach($seguimientos as $s) {
            if($s->fecha_proxima_accion >= $now) {
                $tasks[] = $s;
            }
        }

        $data = [
            'title' => 'Dashboard | CRM Delgado',
            'stats' => [
                'total_clientes' => count($clientes),
                'total_ventas' => $totalVentas,
                'lotes_vendidos' => $lotesVendidos,
                'lotes_disponibles' => $lotesDisponibles
            ],
            'actividad' => array_slice($seguimientos, 0, 5), // last 5 follow-ups
            'tareas' => array_slice($tasks, 0, 5) // next 5 tasks
        ];

        $this->view('home', $data);
    }
}
