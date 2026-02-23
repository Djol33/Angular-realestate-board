<?php

require_once __DIR__ . '/BaseModel.php';

class RealEstateImage extends BaseModel {
    protected $table = 'realestate_image';
    
    public function __construct() {
        parent::__construct();
    }
    
    public function createImage($data) {
        $requiredFields = ['location', 'id_post', 'alt'];
        foreach ($requiredFields as $field) {
            if (!isset($data[$field]) || empty(trim($data[$field]))) {
                return false;
            }
        }
        $base64 = $data['location'];
        if (strpos($base64, 'base64,') !== false) {
            $base64 = explode('base64,', $base64)[1];
        }

        $imageData = base64_decode($base64);
        if ($imageData === false) {
            return false;
        }

        $uploadDir = __DIR__ . '/../../images/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $filename = uniqid('img_', true) . '.png';
        $filePath = $uploadDir . $filename;

        if (file_put_contents($filePath, $imageData) === false) {
            return false;
        }

        $data['location'] = 'images/' . $filename;
        return $this->create($data);
    }
    
    public function getImagesByPost($postId) {
        return $this->findAllBy('id_post', $postId);
    }
    
    public function deleteImagesByPost($postId) {
        $query = "DELETE FROM " . $this->table . " WHERE id_post = :post_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':post_id', $postId);
        
        return $stmt->execute();
    }
}
