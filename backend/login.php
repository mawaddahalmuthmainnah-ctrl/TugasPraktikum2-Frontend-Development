<?php
session_start();
header('Content-Type: application/json');
include 'db.php';

$data = json_decode(file_get_contents("php://input"), true);

$username = $conn->real_escape_string($data['username']);
$password = $data['password'];

$sql = "SELECT * FROM users WHERE username='$username'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    if (password_verify($password, $user['password'])) {
        if ($conn->query("UPDATE users SET status='online' WHERE id=" . (int)$user['id'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int)$user['id'];
            echo json_encode(["status" => "success", "user" => ["id" => $user['id'], "username" => $user['username']]]);
        } else {
            http_response_code(500);
            echo json_encode(["status" => "error", "message" => "Gagal memperbarui status pengguna"]);
        }
    } else {
        echo json_encode(["status" => "error", "message" => "Password salah"]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "User tidak ditemukan"]);
}
?>
