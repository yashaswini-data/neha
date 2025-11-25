<?php
class Database {
    private $host = "127.0.0.1";        // usually localhost or 127.0.0.1
    private $user = "root";             // or your Workbench username
    private $pass = "";                 // password set in Workbench (leave blank if none)
    private $dbname = "college_attendance_db";
    private $port = 3307;               // check Workbench Server Status for the port
    public $conn;

    public function __construct() {
        $this->conn = new mysqli(
            $this->host, 
            $this->user, 
            $this->pass, 
            $this->dbname,
            $this->port
        );

        if ($this->conn->connect_error) {
            die("Connection failed: " . $this->conn->connect_error);
        }
    }

    public function getConnection() {
        return $this->conn;
    }
}
?>
