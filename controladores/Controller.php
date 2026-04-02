<?php
/**
 * Base Controller
 */
class Controller {
    // Load Model
    public function model($model){
        require_once APPROOT . '/modelos/' . $model . '.php';
        return new $model();
    }

    // Load View
    public function view($view, $data = []){
        if(file_exists(APPROOT . '/vistas/' . $view . '.php')){
            require_once APPROOT . '/vistas/' . $view . '.php';
        } else {
            die('Vista no encontrada: ' . APPROOT . '/vistas/' . $view . '.php');
        }
    }
}
