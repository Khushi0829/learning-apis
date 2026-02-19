<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../config/db.php";

// Allow only PUT

if($_SERVER['REQUEST_METHOD'] !=='PUT'){
    echo json_encode([
        "status" => false,
        "message" => "Only Put request allowed"
    ]);
    exit;
}

// get json input

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? '';
$name = trim($data['name'] ?? '');

if(!$id || !$name){
    echo json_encode([
        "status" => false,
        "message" => "All fields are required"
    ]);
    exit;
}

$stmt = $conn->prepare("UPDATE users SET name=? WHERE id=?");
$stmt -> bind_param("si", $name, $id);

if($stmt ->execute()){
    echo json_encode([
        "status" => true,
        "message" => "User updated successfully"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Update failed"
    ]);
}