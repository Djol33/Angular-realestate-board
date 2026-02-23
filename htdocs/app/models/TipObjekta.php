<?php

require_once __DIR__ . '/BaseModel.php';

class TipObjekta extends BaseModel {
    protected $table = 'tip_objekta';
    
    public function __construct() {
        parent::__construct();
    }
    
    public function createTipObjekta($data) {
         if (!isset($data['naziv']) || empty(trim($data['naziv']))) {
            return false;
        }
        
        return $this->create($data);
    }
    
    public function getActiveTypes() {
        return $this->findAll();
    }
}
