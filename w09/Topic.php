<?php
class Topic {
    private $conn;
    private $table_name = "conference_topics";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name;
        return $this->conn->query($query);
    }
}
?>