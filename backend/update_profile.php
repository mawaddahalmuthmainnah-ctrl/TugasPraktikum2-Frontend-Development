<?php
session_start();
header('Content-Type: application/json');
include 'db.php';

if (empty($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Silakan login kembali"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Permintaan tidak valid"]);
    exit;
}

$username = isset($data['username']) && is_string($data['username']) ? trim($data['username']) : '';
$password = '';
$user_id = (int)$_SESSION['user_id'];

if (preg_match('/^.{1,50}$/us', $username) !== 1) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Username harus berisi 1 sampai 50 karakter"]);
    exit;
}

if (array_key_exists('password', $data) && !is_string($data['password'])) {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Password tidak valid"]);
    exit;
}

if (array_key_exists('password', $data)) {
    $password = $data['password'];
}

$check = $conn->prepare("SELECT id FROM users WHERE username=? AND id<>? LIMIT 1");
if (!$check || !$check->bind_param("si", $username, $user_id) || !$check->execute()) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal memeriksa username"]);
    exit;
}

$check->store_result();
if ($check->num_rows > 0) {
    http_response_code(409);
    echo json_encode(["status" => "error", "message" => "Username sudah digunakan"]);
    exit;
}

if ($password !== '') {
    $hashed_password = password_hash($password, PASSWORD_BCRYPT);
    $stmt = $conn->prepare("UPDATE users SET username=?, password=? WHERE id=?");
    $prepared = $stmt && $stmt->bind_param("ssi", $username, $hashed_password, $user_id);
} else {
    $stmt = $conn->prepare("UPDATE users SET username=? WHERE id=?");
    $prepared = $stmt && $stmt->bind_param("si", $username, $user_id);
}

if (!$prepared || !$stmt->execute()) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => "Gagal mengubah profil"]);
    exit;
}

echo json_encode(["status" => "success", "message" => "Profil berhasil diperbarui", "user" => ["username" => $username]]);
?>
