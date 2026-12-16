<?php

class Controller {
    
    // Method untuk memanggil file View Tampilan
    public function view($view, $data = []) {
        // Ekstrak data array agar bisa langsung dicetak sebagai variabel di file View
        extract($data);
        
        //folder root 'views'
        $file_view = dirname(dirname(__DIR__)) . '/views/' . $view . '.php';
        
        if (file_exists($file_view)) {
            require_once $file_view;
        } else {
            die("<b>Fatal Error Tampilan SawitEdu:</b> File Tampilan View <b>views/{$view}.php</b> tidak ditemukan!");
        }
    }

    // Method untuk memanggil file Model
    public function model($model) {
        // Keluar dari folder 'app' lalu temukan folder root 'models'
        $file_model = dirname(dirname(__DIR__)) . '/models/' . $model . '.php';
        
        if (file_exists($file_model)) {
            require_once $file_model;
            return new $model();
        } else {
            die("<b>Fatal Error Model SawitEdu:</b> File Model <b>{$model}.php</b> tidak ditemukan di folder root models/!");
        }
    }
}