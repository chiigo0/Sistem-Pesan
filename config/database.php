<?php
// config/database.php
class Database
{
    private $host = "localhost";
    private $db_name = "modul7";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection()
    {
        if ($this->conn) return $this->conn;
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8mb4",
                $this->username,
                $this->password,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
        } catch (PDOException $e) {
            // stop execution jika gagal konek
            die("Koneksi database gagal: " . $e->getMessage());
        }
        return $this->conn;
    }
}