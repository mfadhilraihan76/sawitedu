<?php
// 1. Memuat Controller dasar agar sistem mengenali class Controller
require_once '../app/core/Controller.php';

// 2. Mengambil URL dari browser dan memecahnya menjadi bagian-bagian
$url = isset($_GET['url']) ? explode('/', filter_var(rtrim($_GET['url'], '/'), FILTER_SANITIZE_URL)) : ['auth', 'index'];

// 3. Menentukan Controller
$controllerName = ucfirst($url[0]) . 'Controller'; 
$controllerFile = '../app/controllers/' . $controllerName . '.php';

if (file_exists($controllerFile)) {
    require_once $controllerFile;
    $controller = new $controllerName;
    
    // 4. Menentukan Method (Action)
    $action = isset($url[1]) && $url[1] != '' ? $url[1] : 'index';
    $params = array_slice($url, 2);
    
    // 5. Menjalankan Method jika ada
    if (method_exists($controller, $action)) {
        call_user_func_array([$controller, $action], $params);
    } else {
        echo "404 - Method Halaman Tidak Ditemukan";
    }
} else {
    echo "404 - Kontroler Tidak Ditemukan";
}
?>