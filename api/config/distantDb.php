<?php
namespace App\Config;
use PDO;
use Exception;  
use PDOException;

class GlobalDatabase {
    private $host = "localhost";
    private $db_name = "films_db";
    private $username = "root";
    private $password = "";
    public $conn;

    public function connect() {
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name};charset=utf8",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch(PDOException $e) {
            http_response_code(500);
            die(json_encode(["error" => "Database Connection Failed: " . $e->getMessage()]));
        }
    }

    public function export(){
        // Fichier de sortie
        $backupFile = 'export.sql';

        // Échappement pour éviter les injections dans la commande shell
        $host = escapeshellarg($this->host);
        //$port = escapeshellarg($port);
        $user = escapeshellarg($this->username);
        $dbname = escapeshellarg($this->db_name);
        $pass = escapeshellarg($this->password);

        // Construction de la commande mysqldump
        $cmd = "mysqldump -h $host -u $user -p'$pass' $dbname > $backupFile";

        // Exécution de la commande
        exec($cmd, $output, $return_var);

        if ($return_var === 0) {
            echo "Export réussi : $backupFile";
        } else {
            echo "Erreur pendant l'export (code : $return_var)";
        }

    }
}
?>