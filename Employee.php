<?php
require 'db.php';

class Employee{
    private $db;

    public function __construct() {
        $this->db = (new Database())->connect();
    }

    public function store($fullname, $address){
        $stmt = $this->db->prepare("INSERT INTO employee (fullname, address) VALUES (?, ?)");
        $stmt->bind_param("ss", $fullname, $address);
        if($stmt->execute()){
            echo "saved";
        }else{
            echo "Execute Error: ".$stmt->error;
        }
    }
}