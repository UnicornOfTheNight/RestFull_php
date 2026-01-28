<?php
require 'connection.php';


function createAdmin($email, $pwd) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO admin (email, pwd) VALUES (?, ?)");
    $stmt->execute([$email, $pwd]);
}

function getAdmins() {
    global $pdo;
    return $pdo->query("SELECT * FROM admin")->fetchAll();
}

function updateAdmin($id, $email, $pwd) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE admin SET email = ?, pwd = ? WHERE id = ?");
    $stmt->execute([$email, $pwd, $id]);
}

function deleteAdmin($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM admin WHERE id = ?");
    $stmt->execute([$id]);
}

// Action handler
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $id = $_POST['id'] ?? null;
    $email = $_POST['email'] ?? '';
    $pwd = $_POST['pwd'] ?? '';

    if ($action === 'update' && $id) {
        updateAdmin($id, $email, $pwd);
    } elseif ($action === 'delete' && $id) {
        deleteAdmin($id);
    }elseif ($action === 'insert') {
        createAdmin($email, $pwd);  
    }

    header('Location: ../adminView.php'); // Redirection après action
    exit;
}
?>
