<?php

class student{
    private $conn; 
    private $table = "students"; 
    public function __construct($db){
        $this->conn = $db; 
    }
    public function getAll(){
        $sql = "SELECT * FROM {$this->table} ORDER BY id DESC"; 
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(); 
        return $stmt->fetchAll(PDO::FETCH_ASSOC);  
    }
}


?>