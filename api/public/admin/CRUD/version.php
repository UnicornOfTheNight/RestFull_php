<?php
require 'connection.php';

function createVersion($table_name, $version_number) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO version (table_name, version_number) VALUES (?, ?)");
    $stmt->execute([$table_name, $version_number]);
}

function getVersions() {
    global $pdo;
    return $pdo->query("SELECT * FROM version")->fetchAll();
}

function updateVersion($table_name, $version_number) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE version SET version_number = ? WHERE table_name = ?");
    $stmt->execute([$version_number, $table_name]);
}

function deleteVersion($table_name) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM version WHERE table_name = ?");
    $stmt->execute([$table_name]);
}

// Action handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $id = $_POST['id'] ?? null;

    if ($action === 'update' && $id) {
        updateVersion($table_name, $version_number);
    } elseif ($action === 'delete' && $id) {
        deleteFilm($id);
    }

    header('Location: ../adminView.php'); // Redirection après action
    exit;
}
?>
