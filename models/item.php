<?php

class Item {

    private $conn;
    private $table = "items";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {

        $query = "SELECT * FROM " . $this->table;
        $result = $this->conn->query($query);

        return $result;
    }
}