<?php
class Database
{
    private $host = "localhost";
    private $db_name = "your_database_name";
    private $username = "your_database_user";
    private $password = "your_database_password";
    public $conn;

    public function getConnection()
    {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8",
                $this->username,
                $this->password
            );
        } catch (PDOException $exception) {
            error_log("Database connection failed.");
        }

        return $this->conn;
    }
}
?>
