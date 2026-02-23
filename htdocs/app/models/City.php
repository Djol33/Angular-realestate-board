<?php

require_once __DIR__ . '/BaseModel.php';

class City extends BaseModel {
    protected $table = 'city';
    
    public function __construct() {
        parent::__construct();
    }
    
    public function createCity($data) {
         $requiredFields = ['city', 'zip', 'opstina'];
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty(trim($data[$field]))) {
                return false;
            }
        }
        
        return $this->create($data);
    }
    
    public function getCitiesByOpstina($opstina) {
        return $this->findAllBy('opstina', $opstina);
    }
    
    public function searchCities($searchTerm) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE city LIKE :search OR opstina LIKE :search 
                  ORDER BY city ASC";
        $stmt = $this->db->prepare($query);
        $searchParam = '%' . $searchTerm . '%';
        $stmt->bindParam(':search', $searchParam);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    public function getAllOpstine() {
        $query = "SELECT DISTINCT opstina FROM " . $this->table . " ORDER BY opstina ASC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
}
