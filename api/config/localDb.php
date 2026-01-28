<?php
namespace App\Config;
use PDO;
use Exception;
use PDOException;
use App\Config\GlobalDatabase;
//require_once __DIR__ . '/distantDb.php';
class LocalDatabase{
    private $db_path = __DIR__ . '/../database/filmstest.db';
    public $conn;
    private $mysql;

    public function __construct() {
        $this->InitDb();
    }

    public function InitDb() {
        try {
            $this->conn = new PDO("sqlite:" . $this->db_path);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $distantDb = new GlobalDatabase();
            $this->mysql = $distantDb->connect();
            if (!$this->mysql) {
                http_response_code(500);
                die(json_encode(["error" => "MySQL Connection Failed"]));
            }
            return $this->conn;
        } catch(PDOException $e) {
            http_response_code(500);
            die(json_encode(["error" => "SQLite Connection Failed: " . $e->getMessage()]));
        }
    }

    
}
?>