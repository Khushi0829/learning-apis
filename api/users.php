<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../config/db.php";

// allow only get

if($_SERVER['REQUEST_METHOD'] !== 'GET'){
    echo json_encode([
        "status" => false,
        "message" => "Only Get method allowed"
    ]);
    exit;
}

// Fetch users

$sql ="SELECT id, name, email FROM users";
$result = $conn->query($sql);

$users =[];

while($row = $result->fetch_assoc()){
    $users[] = $row;
}

echo json_encode([
    "status" => true,
    "users" => $users
]);