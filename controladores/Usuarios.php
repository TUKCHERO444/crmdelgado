<?php
/**
 * Usuarios Controller
 */
class Usuarios extends Controller {
    private $usuarioModel;

    public function __construct(){
        $this->usuarioModel = $this->model('Usuario');
    }

    // Login process
    public function login(){
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $_POST = filter_input_array(INPUT_POST, FILTER_SANITIZE_STRING);

            $nombre = trim($_POST['nombre']);
            $clave = trim($_POST['clave']);

            $user = $this->usuarioModel->login($nombre, $clave);

            if($user){
                // Start Session
                session_start();
                $_SESSION['user_id'] = $user->id;
                $_SESSION['user_nombre'] = $user->nombre;
                $_SESSION['user_rol'] = $user->rol;
                
                header('location: ' . BASE_URL);
            } else {
                $data = [
                    'error' => 'Nombre de usuario o contraseña incorrectos',
                    'title' => 'Inicio de Sesión'
                ];
                $this->view('usuarios/login', $data);
            }
        } else {
            $this->view('usuarios/login', ['title' => 'Inicio de Sesión']);
        }
    }

    // Logout
    public function logout(){
        session_start();
        unset($_SESSION['user_id']);
        unset($_SESSION['user_nombre']);
        unset($_SESSION['user_rol']);
        session_destroy();
        header('location: ' . BASE_URL . 'usuarios/login');
    }
}
