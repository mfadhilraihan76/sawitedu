<?php
require_once __DIR__ . '/../config/Database.php';

class UserModel extends Database {
    
    public function checkLogin($username, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :username AND password = :password");
        $stmt->execute(['username' => $username, 'password' => $password]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function insertUser($data) {
        $stmt = $this->db->prepare("INSERT INTO users (username, password, nama_lengkap, role) VALUES (:username, :password, :nama_lengkap, :role)");
        return $stmt->execute($data);
    }
}