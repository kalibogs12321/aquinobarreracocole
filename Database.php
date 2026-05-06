<?php
class Database {
    private $host = "sql100.infinityfree.com";
    private $db_name = "if0_41725061_smartorder";
    private $username = "if0_41725061";
    private $password = "m9qzuQ7tQaIfGR9";

    public function connect() {
        try {
            return new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
        } catch(PDOException $e) {
            die("Connection failed: " . $e->getMessage());
        }
    }
}
?>