<?php
require 'db.php';

// Устгах үйлдлийг зөвхөн POST хүсэлтээр зөвшөөрнө
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

$stmt = $conn->prepare('DELETE FROM skills WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();

header('Location: index.php?msg=deleted');
exit;
