<?php

header("Content-Type: application/json");

require_once __DIR__ . "/../../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);


$email = trim($data['email'] ?? '');
$password = $data['password'] ?? '';

if ($email === '' || $password ==='' ){
    echo json_encode([
        "status" => false,
        "message" => "All fields required"
    ]);
    exit;
}

$stmt = $conn->prepare("SELECt * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if($result ->num_rows === 1){

    $user = $result->fetch_assoc();
    if(password_verify($password, $user['password'])){
        echo json_encode([
            "status" => true,
            "message" => "Login Successful",
            "url" => "http://localhost/learning-apis/api/users.html"
        ]);
        exit;
    } else{
        echo json_encode([
            "status" => false,
            "message" => "Invalid Password"
        ]);
        exit;
    }
    
} else {
    echo json_encode([
        "status" => false,
        "message" => "User not found"
    ]);
    exit;   
}
?>