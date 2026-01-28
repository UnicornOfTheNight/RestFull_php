<?php
require 'connection.php';


function createActeur($nom, $date_naissance, $date_deces = null) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO acteurs (nom, date_naissance, date_deces) VALUES (?, ?, ?)");
    $stmt->execute([$nom, $date_naissance, $date_deces]);
}

function getActeurs() {
    global $pdo;
    return $pdo->query("SELECT * FROM acteurs")->fetchAll();
}

function getActeursById($id) {
    global $pdo;
    return $pdo->query("SELECT * FROM acteurs WHERE id = " . $id)->fetchAll();
}

function updateActeur($id, $nom, $date_naissance, $date_deces) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE acteurs SET nom = ?, date_naissance = ?, date_deces = ? WHERE id = ?");
    $stmt->execute([$nom, $date_naissance, $date_deces, $id]);
}

function deleteActeur($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM acteurs WHERE id = ?");
    $stmt->execute([$id]);
}

// Action handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $id = $_POST['id'] ?? null;
    $nom = $_POST['nom'] ?? null;
    $date_naissance = $_POST['date_naissance'] ?? null;
    $date_deces = $_POST['date_deces'] ?? null;

    if ($action === 'insert') {
        createActeur($nom, $date_naissance, $date_deces);
    }
    else if ($action === 'update' && $id) {
        updateActeur($id, $nom, $date_naissance, $date_deces);
    } elseif ($action === 'delete' && $id) {
        deleteActeur($id);
    }

    header('Location: ../adminView.php'); // Redirection après action
    exit;
}
?>
