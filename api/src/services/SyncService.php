<?php
namespace App\Services;
use PDO;
use PDOException;   
use Exception;

class SyncService {
    private $db_path = __DIR__ . '/../../database/filmsDb.db';
    public $sqlite;
    private $mysql;

    public function __construct() {
        $this->InitDistantDb();
        $this->InitLocalDb();
    }

    public function InitDistantDb() {
        $host = "localhost";
        $db_name = "films_db";
        $username = "root";
        $password = "";

        try {
            $this->mysql = new PDO(
                "mysql:host={$host};dbname={$db_name};charset=utf8",
                $username,
                $password
            );
            $this->mysql->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            http_response_code(500);
            die(json_encode(["error" => "Database Connection Failed: " . $e->getMessage()]));
        }
    }

    public function InitLocalDb() {
        try {
            $this->sqlite = new PDO("sqlite:" . $this->db_path);
            $this->sqlite->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            http_response_code(500);
            die(json_encode(["error" => "SQLite Connection Failed: " . $e->getMessage()]));
        }
    }

    function getMySQLStructure(string $table): array {
        $columns = [];
        $stmt = $this->mysql->query("SHOW FULL COLUMNS FROM `$table`");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $columns[$row['Field']] = [
                'Type' => $row['Type'],
                'Null' => $row['Null'],
                'Default' => $row['Default'],
                'Extra' => $row['Extra'],
                'Comment' => $row['Comment'],
            ];
        }

        $indexes = [];
        $stmt = $this->mysql->query("SHOW INDEX FROM `$table`");
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $key = $row['Key_name'];
            $indexes[$key]['columns'][] = $row['Column_name'];
            $indexes[$key]['unique'] = !$row['Non_unique'];
        }

        $primary = isset($indexes['PRIMARY']) ? $indexes['PRIMARY']['columns'] : [];

        return [
            'columns' => $columns,
            'primary' => $primary,
            'indexes' => array_filter($indexes, fn($k) => $k !== 'PRIMARY', ARRAY_FILTER_USE_KEY),
        ];
    }

    function sqliteTableExists(string $table): bool {
        $stmt = $this->sqlite->prepare("SELECT name FROM sqlite_master WHERE type='table' AND name=:name");
        $stmt->execute(['name' => $table]);
        return $stmt->fetch() !== false;
    }

    function normalizeType(string $mysqlType): string {
        $type = strtolower($mysqlType);
        if (str_contains($type, 'int')) return 'INTEGER';
        if (str_contains($type, 'char') || str_contains($type, 'text')) return 'TEXT';
        if (str_contains($type, 'blob')) return 'BLOB';
        if (str_contains($type, 'real') || str_contains($type, 'float') || str_contains($type, 'double')) return 'REAL';
        return 'TEXT';
    }

    function createSQLiteTable(string $table, array $structure): void {
        $columnsSQL = [];
        foreach ($structure['columns'] as $col => $def) {
            $type = $this->normalizeType($def['Type']);
            $null = $def['Null'] === 'NO' ? 'NOT NULL' : '';
            $default = $def['Default'] !== null ? "DEFAULT " . $this->sqlite->quote($def['Default']) : '';
            $extra = str_contains(strtolower($def['Extra']), 'auto_increment') ? 'PRIMARY KEY AUTOINCREMENT' : '';
            $columnsSQL[] = "`$col` $type $null $default $extra";
        }

        $sql = "CREATE TABLE `$table` (\n" . implode(",\n", $columnsSQL) . "\n);";
        $this->sqlite->exec("DROP TABLE IF EXISTS `$table`");
        $this->sqlite->exec($sql);

        // Index
        foreach ($structure['indexes'] as $name => $index) {
            $cols = implode('`,`', $index['columns']);
            $unique = $index['unique'] ? 'UNIQUE' : '';
            $this->sqlite->exec("CREATE $unique INDEX `$name` ON `$table` (`$cols`);");
        }
    }

    //if global_database changed -> do syncStructure
    //returns true if the version is the same in both databases
    function versionChanged($table){
        //$table = 'global_database';
        try{
            $stmt = $this->sqlite->prepare("SELECT version_number FROM version WHERE table_name=:table");
            $stmt->execute(['table' => $table]);
            $resultLocal = $stmt->fetch();

            $stmt = $this->mysql->prepare("SELECT version_number FROM version WHERE table_name=:table");
            $stmt->execute(['table' => $table]);
            $resultGlobal = $stmt->fetch();
            return !($resultLocal && $resultGlobal && $resultLocal['version_number'] === $resultGlobal['version_number']); 
        }catch (Exception $e) {
            return true; // En cas d'erreur, on considère que la version a changé
        }        
    }

    function getVersionDistant($table_name) {
        $stmt = $this->mysql->prepare("SELECT version_number FROM version WHERE table_name = ?");
        $stmt->execute([$table_name]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result["version_number"];
    }

    function createAvisTable() {
        $this->sqlite->exec("CREATE TABLE IF NOT EXISTS avis (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            film_id INTEGER NOT NULL,
            note INTEGER CHECK(note >= 0 AND note <= 5),
            commentaire TEXT,
            date_avis TEXT DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (film_id) REFERENCES films(id)
        )");
        $this->sqlite->exec("CREATE INDEX IF NOT EXISTS idx_film_id ON avis(film_id)");
    }

    function syncMySQLToSQLite() {
        //check si data modifiées
        $structureChanged = $this->versionChanged("global_database");
        
        $stmt = $this->mysql->query("SHOW tables FROM `films_db`");
        $result = $stmt->fetchAll(PDO::FETCH_NUM);
        if (!$result) {
            echo "❌ Aucune table trouvée dans la base distante.\n";
            return;
        }     

        foreach ($result as $table) {
            $tableName = $table[0];
            if($structureChanged){
                $remoteStruct = $this->getMySQLStructure( $tableName);
                $this->createSQLiteTable( $tableName, $remoteStruct);
                //remplir avec les données
                $this->syncData($tableName);
            }
            else{
                //check la version de la table;
                if($table[0] != "version" && $this->versionChanged($tableName)){
                    echo "⚠️ Synchronisation nécessaire pour la table $tableName.\n";
                    $this->syncData($tableName);
                    //change version in database 
                    $versionDistant = $this->getVersionDistant($tableName);
                    //update version in local database
                    $stmt = $this->sqlite->prepare("UPDATE version SET version_number = ? WHERE table_name = ?");
                    $stmt->execute([$versionDistant, $tableName]);
                    //$stmt->bind_param("sss", $versionDistant, $tableName);
                    //$stmt->execute();

                    
                    echo "✅ La table $tableName a été synchronisée avec succès.\n";
                }
            }
            
        }  
       
        echo "✅ Synchronisation terminée.\n";
        $this->createAvisTable(); // Créer la table avis si elle n'existe pas
    }

    function syncData($table_name) {
        $stmt = $this->mysql->query("SELECT * FROM `$table_name`");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($rows)) {
            // 2. Préparer l'insertion dans la base locale
            $columns = array_keys($rows[0]);
            $placeholders = rtrim(str_repeat('?,', count($columns)), ',');

            $insertSQL = "INSERT OR REPLACE INTO `$table_name` (" . implode(',', $columns) . ") VALUES ($placeholders)";
            $insertStmt = $this->sqlite->prepare($insertSQL);

            // 3. Insérer chaque ligne
            foreach ($rows as $row) {
                try{
                $insertStmt->execute(array_values($row));

                }catch (Exception $e) {
                    echo "Erreur lors de l'insertion dans la table $table_name: " . $e->getMessage() . "<br>";
                    continue; // Passer à la ligne suivante en cas d'erreur
                }
            }
            echo "Table $table_name transférée avec succès.<br>";
        } else {
            echo "Table $table_name vide ou erreur de lecture.<br>";
        }
    }
}
?>