<?php
class Database{
    private $host = "localhost";
    private $db_name = "mvc";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try{
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name,
            $this->username, $this->password);
            $tis->connexec("set names utf8");
            $tis->conn->setAttribute(PDO: :ATTR_ERRMODE, PDO: :ERRMODE_EXCEPTION);
        } catch(PDOExpection $expection){
            echo "connection errror: " . $exception->getMassage();
        }
        return $this->conn;
    }
}
?>