<?php

require_once __DIR__ . '/BaseModel.php';
error_reporting(E_ALL & ~E_WARNING & ~E_NOTICE);
class RealEstate extends BaseModel {
    protected $table = 'realestate';
    
    public function __construct() {
        parent::__construct();
    }
    
    public function createRealEstate($data) {
        $requiredFields = ['title', 'city', 'adress', 'typeObject', 'numberOfRooms', 'area', 'price', 'description', 'owner', ];
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty(trim($data[$field]))) {
                return false;
            }
        }
        
        $data['is_active'] = isset($data['is_active']) ? (int)$data['is_active'] : 1;
        
        return $this->create($data);
    }
    
    public function getRealEstateWithDetails($id) {
        $id = (int)$id;

        $query = "SELECT re.*, 
       c.city AS city_name, 
       c.zip, 
       c.opstina, 
       t.naziv AS type_name,
       u.email ".(isset($_SESSION['user_id']) && $_SESSION['user_id']?",(re.owner = ".$_SESSION['user_id'].") AS is_owner": "")."
FROM realestate re
INNER JOIN city c ON re.city = c.zip 
INNER JOIN tip_objekta t ON re.typeObject = t.id 
INNER JOIN users u ON re.owner = u.user_id
WHERE re.id = $id
";

        $stmt = $this->db->prepare($query);

        $stmt->execute();
        return $stmt->fetch();
    }
    public function getRealEstateWithParams($title, $city, $type) {
        try{
        $query = "SELECT re.*, c.city as city_name, c.zip, c.opstina, `to`.naziv as type_name, u.f_name, u.l_name 
          FROM " . $this->table . " re 
          LEFT JOIN city c ON re.city = c.zip 
          LEFT JOIN tip_objekta `to` ON re.typeObject = `to`.id 
          LEFT JOIN users u ON re.owner = u.user_id 
          WHERE ".($city?"c.id IN ($city) AND":"")." re.typeObject IN ($type)  ".($title?"AND re.title LIKE '%$title%' ":"")." AND 1 ORDER BY id DESC";

        $stmt = $this->db->prepare($query);
         $stmt->execute();

        return $stmt->fetchAll();}
        catch (Exception $e){

        }
    }
    public function getAllRealEstateWithDetails() {
        $query = "SELECT re.*, c.city as city_name, c.zip, c.opstina, to.naziv as type_name, u.f_name, u.l_name 
                  FROM " . $this->table . " re 
                  LEFT JOIN city c ON re.city = c.id 
                  LEFT JOIN tip_objekta to ON re.typeObject = to.id 
                  LEFT JOIN users u ON re.owner = u.user_id 
                  ORDER BY re.id DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    public function getActiveRealEstate() {
        $query = "SELECT re.*, c.city as city_name, c.zip, c.opstina, to.naziv as type_name, u.f_name, u.l_name 
                  FROM " . $this->table . " re 
                  LEFT JOIN city c ON re.city = c.id 
                  LEFT JOIN tip_objekta to ON re.typeObject = to.id 
                  LEFT JOIN users u ON re.owner = u.user_id 
                  WHERE re.is_active = 1 
                  ORDER BY re.id DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    public function getRealEstateByOwner($ownerId) {
        $query = "SELECT re.*, c.city as city_name, c.zip, c.opstina, t.naziv as type_name 
                  FROM " . $this->table . " re 
                  LEFT JOIN city c ON re.city = c.zip
                  LEFT JOIN tip_objekta t ON re.typeObject = t.id 
                  WHERE re.owner = $ownerId
                  ORDER BY re.id DESC";
        $stmt = $this->db->prepare($query);
         $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    public function searchRealEstate($filters = []) {
        $query = "SELECT re.*, c.city as city_name, c.zip, c.opstina, to.naziv as type_name, u.f_name, u.l_name 
                  FROM " . $this->table . " re 
                  LEFT JOIN city c ON re.city = c.id 
                  LEFT JOIN tip_objekta to ON re.typeObject = to.id 
                  LEFT JOIN users u ON re.owner = u.user_id 
                  WHERE re.is_active = 1";
        
        $params = [];
        
        if (!empty($filters['city'])) {
            $query .= " AND re.city = :city";
            $params[':city'] = $filters['city'];
        }
        
        if (!empty($filters['typeObject'])) {
            $query .= " AND re.typeObject = :typeObject";
            $params[':typeObject'] = $filters['typeObject'];
        }
        
        if (!empty($filters['minPrice'])) {
            $query .= " AND re.price >= :minPrice";
            $params[':minPrice'] = $filters['minPrice'];
        }
        
        if (!empty($filters['maxPrice'])) {
            $query .= " AND re.price <= :maxPrice";
            $params[':maxPrice'] = $filters['maxPrice'];
        }
        
        if (!empty($filters['minArea'])) {
            $query .= " AND re.area >= :minArea";
            $params[':minArea'] = $filters['minArea'];
        }
        
        if (!empty($filters['maxArea'])) {
            $query .= " AND re.area <= :maxArea";
            $params[':maxArea'] = $filters['maxArea'];
        }
        
        if (!empty($filters['terrace'])) {
            $query .= " AND re.terrace = :terrace";
            $params[':terrace'] = $filters['terrace'];
        }
        
        $query .= " ORDER BY re.id DESC";
        
        $stmt = $this->db->prepare($query);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    public function updateRealEstate($id, $data) {
        unset($data['id'], $data['owner']);
        
        return $this->update($id, $data);
    }
}
