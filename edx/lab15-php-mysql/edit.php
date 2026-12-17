<?php
require 'db.php';
require 'validate.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$stmt = $conn->prepare('SELECT * FROM skills WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$skill = $stmt->get_result()->fetch_assoc();

if (!$skill) {
    http_response_code(404);
    die('Ийм дугаартай мөр олдсонгүй. <a href="index.php">Буцах</a>');
}

$title = 'Ур чадвар засах: ' . $skill['name'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$skill, $errors] = validate_skill($_POST, $categories);

    if (!$errors) {
        $stmt = $conn->prepare('UPDATE skills SET name = ?, category = ?, level = ?, years = ?, description = ? WHERE id = ?');
        $stmt->bind_param('ssidsi', $skill['name'], $skill['category'], $skill['level'], $skill['years'], $skill['description'], $id);
        $stmt->execute();
        header('Location: index.php?msg=updated');
        exit;
    }
}

require 'form.php';
