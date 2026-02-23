<?php

require_once __DIR__ . '/BaseModel.php';

class User extends BaseModel {
    protected $table = 'users';
    
    public function __construct() {
        parent::__construct();
    }
    
    public function createUser($data) {
         $requiredFields = ['f_name', 'l_name', 'email', 'password'];
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty(trim($data[$field]))) {
                return false;
            }
        }
        
         if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        
         if ($this->findBy('email', $data['email'])) {
            return false;
        }
        
         $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        
         $data['role'] = isset($data['role']) ? (int)$data['role'] : 1;
        $data['is_active'] = isset($data['is_active']) ? (int)$data['is_active'] : 1;
        
        return $this->create($data);
    }
    
    public function authenticate($email, $password) {
        $user = $this->findBy('email', $email);
        
        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            return $user;
        }
        
        return false;
    }
    
    public function getUserByEmail($email) {
        $user = $this->findBy('email', $email);
        if ($user) {
            unset($user['password']);
        }
        return $user;
    }
    
    public function updateUser($id, $data) {
         if (isset($data['password'])) {
            unset($data['password']);
        }
        
        return $this->update($id, $data);
    }
    
    public function changePassword($id, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->update($id, [
            'password' => $hashedPassword
        ]);
    }
    
    public function getAllUsers() {
        $users = $this->findAll();
         foreach ($users as &$user) {
            unset($user['password']);
        }
        return $users;
    }
}
