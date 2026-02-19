<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../../config/db.php";

// Allow only post

if($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode([
        "status" => false,
        "message" => "Only Post method allow"
    ]);
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($name=== '' || $email === '' || $password === ''){
    echo json_encode([
        "status" => false,
        "message" => "All fields required"
    ]);
    exit;
}

// Check if email exists

$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt ->bind_param("s", $email );
$stmt ->execute();
$result = $stmt->get_result();

if ($result ->num_rows > 0){
    echo json_encode([
        "status" => false,
        "message" => "Email already exists"
    ]);
    exit;
}

// Hash password

$hash = password_hash($password, PASSWORD_DEFAULT);

// Insert user

$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (? ,? , ?)");
$stmt->bind_param("sss", $name, $email, $hash);

if($stmt->execute()){
    echo json_encode([
        "status" => true,
        "message" => "User registered successfully"
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "Registration failed"
    ]);
}