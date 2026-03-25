<?php
header('Content-Type: application/json');
include '../config/db.php';

$search = isset($_GET['q']) ? $_GET['q'] : '';

if(strlen($search) > 0) {
    $stmt = $pdo->prepare("SELECT id, name, composition, price FROM medicines WHERE name LIKE ? LIMIT 10");
    $stmt->execute(["%$search%"]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($results);
} else {
    echo json_encode([]);
}
?>