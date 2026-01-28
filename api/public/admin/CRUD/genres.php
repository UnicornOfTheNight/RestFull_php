<?php

require 'connection.php';

function createGenre($nom) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO genres (nom) VALUES (?)");
    $stmt->execute([$nom]);
}

function getGenres() {
    global $pdo;
    return $pdo->query("SELECT * FROM genres")->fetchAll();
}

function getGenreById($id) {
    global $pdo;
    return $pdo->query("SELECT * FROM genres WHERE id=" . $id)->fetchAll();
}

function updateGenre($id, $nom) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE genres SET nom = ? WHERE id = ?");
    $stmt->execute([$nom, $id]);
}

function deleteGenre($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM genres WHERE id = ?");
    $stmt->execute([$id]);
}

// Action handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $id = $_POST['id'] ?? null;
    $nom = $_POST['nom'] ?? null;
    if ($action === 'insert') {
        createGenre($nom);
    }else if ($action === 'update' && $id) {
        updateGenre($id, $nom);
    } elseif ($action === 'delete' && $id) {
        deleteGenre($id);
    }

    header('Location: ../adminView.php'); // Redirection après action
    exit;
}
?>
