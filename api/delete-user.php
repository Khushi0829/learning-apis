<?php
header("Content-Type: application/json");
require_once __DIR__ . "/../config/db.php";

if($_SERVER['REQUEST_METHOD'] !== 'DELETE'){
    echo json_encode(["status"=>false,"message"=>"Only DELETE allowed"]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$id = $data['id'] ?? '';

if($id == ''){
    echo json_encode([
        "status"=>false,
        "message"=>"User ID required"]);
    exit;
}
 
$stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
$stmt->bind_param("i",$id);
if ($stmt->execute()) {
    echo json_encode([
        "status" => true,
        "message" => "User deleted successfully"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Delete failed"
    ]);
}