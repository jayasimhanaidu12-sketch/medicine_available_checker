<?php
header('Content-Type: application/json');
include '../config/db.php';

$lat = isset($_GET['lat']) ? $_GET['lat'] : 0;
$lng = isset($_GET['lng']) ? $_GET['lng'] : 0;

if($lat && $lng) {
    // Simple query for pharmacies (in real application, you would calculate distance)
    $stmt = $pdo->query("SELECT * FROM pharmacies LIMIT 20");
    $pharmacies = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($pharmacies);
} else {
    echo json_encode([]);
}
?>