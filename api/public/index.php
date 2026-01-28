<?php declare(strict_types=1);
// ta bdd ici
$config = [
    'host'     => 'localhost',
    'dbname'   => 'films_db',
    'user'     => 'root',
    'pass'     => '',
    'charset'  => 'utf8mb4',
];
 
$dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset={$config['charset']}";
 
$pdoOptions = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
 
try {
    $db = new PDO($dsn, $config['user'], $config['pass'], $pdoOptions);
    $db->beginTransaction();
 
    $listeTables = [
        // tes table ici
        'acteurs',
        'films',  
        'genres',
        'realisateurs',
        'version',
        'film_acteurs', // Table de liaison entre films et acteurs
        'support'
    ];
 
    $donnees = [];
 
    foreach ($listeTables as $nomTable) {
        $query = $db->query("SELECT * FROM `$nomTable`");
        $donnees[$nomTable] = $query->fetchAll();
    }
 
    $versionStmt = $db->query("SELECT * FROM `version`");
    $donnees['version'] = $versionStmt->fetch();
 
    $db->commit();
 
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
 
} catch (Exception $err) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
 
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'erreur'  => 'Échec récupération données',
        'detail'  => $err->getMessage()
    ], JSON_UNESCAPED_UNICODE);
}
 