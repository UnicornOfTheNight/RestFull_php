<?php

require 'connection.php';
function createSupport($type, $numero_serie) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO support (type, numero_serie) VALUES (?, ?)");
    $stmt->execute([$type, $numero_serie]);
}

function getSupports() {
    global $pdo;
    return $pdo->query("SELECT * FROM support")->fetchAll();
}

function updateSupport($id, $type, $numero_serie) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE support SET type = ?, numero_serie = ? WHERE id = ?");
    $stmt->execute([$type, $numero_serie, $id]);
}

function deleteSupport($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM support WHERE id = ?");
    $stmt->execute([$id]);
}

// Action handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $id = $_POST['id'] ?? null;
    $type = $_POST['type'] ?? null;
    $numero_serie = $_POST['numero_serie'] ?? null;
    if ($action === 'insert') {
        createSupport($type, $numero_serie);
    }else if ($action === 'update' && $id) {
        updateSupport($id, $type, $numero_serie);
    } elseif ($action === 'delete' && $id) {
        deleteSupport($id);
    }

    header('Location: ../adminView.php'); // Redirection après action
    exit;
}
?>
