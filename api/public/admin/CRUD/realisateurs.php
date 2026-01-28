<?php

require 'connection.php';

function createRealisateur($nom, $date_naissance) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO realisateurs (nom, date_naissance) VALUES (?, ?)");
    $stmt->execute([$nom, $date_naissance]);
}

function getRealisateurs() {
    global $pdo;
    return $pdo->query("SELECT * FROM realisateurs")->fetchAll();
}

function getRealisateursById($id) {
    global $pdo;
    return $pdo->query("SELECT * FROM realisateurs WHERE id=". $id)->fetchAll();
}


function updateRealisateur($id, $nom, $date_naissance) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE realisateurs SET nom = ?, date_naissance = ? WHERE id = ?");
    $stmt->execute([$nom, $date_naissance, $id]);
}

function deleteRealisateur($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM realisateurs WHERE id = ?");
    $stmt->execute([$id]);
}

// Action handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $id = $_POST['id'] ?? null;
    $titre = $_POST['nom'] ?? null; // Assuming 'nom' is the field for the director's name
    $date_naissance = $_POST['date_naissance'] ?? null; // Assuming 'date_naissance' is the field for the director's birth date

    if ($action === 'insert') {
        createRealisateur($titre, $date_naissance);
    }
    else if ($action === 'update' && $id) {
        updateRealisateur($id, $titre, $date_naissance);
    } elseif ($action === 'delete' && $id) {
        deleteRealisateur($id);
    }

    header('Location: ../adminView.php'); // Redirection après action
    exit;
}
?>
