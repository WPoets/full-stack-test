<?php
require_once "../models/Database.php";
require_once "../models/item.php";

class SliderController {

    private $item;

    public function __construct() {
        $db = (new Database())->connect();
        $this->item = new Item($db);
    }

    public function getData() {

        $result = $this->item->getAll();

        $data = [];

        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }

        echo json_encode($data);
    }
}
?>