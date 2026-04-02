<?php
require_once 'config/config.php';

spl_autoload_register(function($className){
    if(file_exists('config/' . $className . '.php')){
        require_once 'config/' . $className . '.php';
    } elseif(file_exists('controladores/' . $className . '.php')){
        require_once 'controladores/' . $className . '.php';
    } elseif(file_exists('modelos/' . $className . '.php')){
        require_once 'modelos/' . $className . '.php';
    }
});

// Simple Router (Mental model: url=controller/method/id)
$url = isset($_GET['url']) ? explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL)) : ['Home'];
$controllerName = ucwords($url[0]);
$method = isset($url[1]) ? $url[1] : 'index';
$params = array_slice($url, 2);

// Check if controller exists
if(file_exists('controladores/' . $controllerName . '.php')){
    $currentController = new $controllerName;
    // Check if method exists
    if(method_exists($currentController, $method)){
        // Call method with params if any (this would normally be handled by a more robust Core class)
        call_user_func_array([$currentController, $method], $params);
    }
}


?>
