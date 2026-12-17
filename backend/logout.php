<?php
session_start();
header('Content-Type: application/json');
include 'db.php';

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Sesi login tidak ditemukan"]);
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$stmt = $conn->prepare("UPDATE users SET status='offline' WHERE id=?");

if (!$stmt || !$stmt->bind_param("i", $user_id) || !$stmt->execute()) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal logout"]);
    exit;
}

$_SESSION = [];
session_destroy();
echo json_encode(["status" => "success"]);
?>
