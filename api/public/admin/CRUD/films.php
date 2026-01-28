<?php
require 'connection.php';

function createFilm($titre, $synopsis, $annee, $duree, $genre_id, $realisateur_id) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO films (titre, synopsis, annee, duree, genre_id, realisateur_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$titre, $synopsis, $annee, $duree, $genre_id, $realisateur_id]);
}

function getFilms() {
    global $pdo;
    return $pdo->query("SELECT * FROM films")->fetchAll();
}

function getFilmById($id) {
    global $pdo;
    return $pdo->query("SELECT * FROM films WHERE id=". $id)->fetchAll();
}

function updateFilm($id, $titre, $synopsis, $annee, $duree, $genre_id, $realisateur_id) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE films SET titre = ?, synopsis = ?, annee = ?, duree = ?, genre_id = ?, realisateur_id = ? WHERE id = ?");
    $stmt->execute([$titre, $synopsis, $annee, $duree, $genre_id, $realisateur_id, $id]);
}

function deleteFilm($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM films WHERE id = ?");
    $stmt->execute([$id]);
}

// Action handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $id = $_POST['id'] ?? null;
    $titre = $_POST['titre'] ?? null;
    $synopsis = $_POST['synopsis'] ?? null; 
    $annee = $_POST['annee'] ?? null;
    $duree = $_POST['duree'] ?? null;
    $genre_id = $_POST['genre_id'] ?? null;
    $realisateur_id = $_POST['realisateur_id'] ?? null;

    if ($action === 'insert') {
        createFilm($titre, $synopsis, $annee, $duree, $genre_id, $realisateur_id);
    }
    else if ($action === 'update' && $id) {
        updateFilm($id, $titre, $synopsis, $annee, $duree, $genre_id, $realisateur_id);
    } elseif ($action === 'delete' && $id) {
        deleteFilm($id);
    }

    header('Location: ../adminView.php'); // Redirection après action
    exit;
}
?>
