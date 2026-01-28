<?php
require 'connection.php';


function addActeurToFilm($film_id, $acteur_id) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO film_acteurs (film_id, acteur_id) VALUES (?, ?)");
    $stmt->execute([$film_id, $acteur_id]);
}

function getFilmActeurs() {
    global $pdo;
    return $pdo->query("SELECT * FROM film_acteurs")->fetchAll();
}

function deleteFilmActeur($film_id, $acteur_id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM film_acteurs WHERE film_id = ? AND acteur_id = ?");
    $stmt->execute([$film_id, $acteur_id]);
}

// Action handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $film_id = $_POST['film_id'] ?? null;
    $acteur_id = $_POST['acteur_id'] ?? null;

    if ($action === 'insert' && $film_id && $acteur_id) {
        addActeurToFilm($film_id, $acteur_id);
    }else if ($action === 'delete' && $_POST['film_id'] && $_POST['acteur_id']) {
        deleteFilmActeur($_POST['film_id'], $_POST['acteur_id']);
    }

    header('Location: ../adminView.php'); // Redirection après action
    exit;
}
?>
