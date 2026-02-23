<?php

namespace App\models;
require_once __DIR__ . '/BaseModel.php';
use BaseModel;

class HeaderModel extends BaseModel
{
    public function getHeader() {
        $query = "SELECT * FROM header";
        $stmt = $this->db->prepare($query);

        $stmt->execute();

        return $stmt->fetchAll();
    }
}