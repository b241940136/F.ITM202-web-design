<?php
require 'db.php';
require 'validate.php';

$title = 'Шинэ ур чадвар нэмэх';
$skill = ['name' => '', 'category' => 'Frontend', 'level' => 50, 'years' => 0, 'description' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    [$skill, $errors] = validate_skill($_POST, $categories);

    if (!$errors) {
        $stmt = $conn->prepare('INSERT INTO skills (name, category, level, years, description) VALUES (?, ?, ?, ?, ?)');
        $stmt->bind_param('ssids', $skill['name'], $skill['category'], $skill['level'], $skill['years'], $skill['description']);
        $stmt->execute();
        header('Location: index.php?msg=added');
        exit;
    }
}

require 'form.php';
