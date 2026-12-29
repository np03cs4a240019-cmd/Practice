<?php
require 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM Pages WHERE bookID = ?');
    $stmt->execute([$_POST['id']]);
}

header('Location: index.php');
exit;