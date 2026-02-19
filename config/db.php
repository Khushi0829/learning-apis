<?php

$host = "localhost";
$user = "root";
$pass = "";
$db = "api_project";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn -> connect_error){
    die (json_encode([
        "status" => false,
        "message" => "database connection failed " 
    ]));
} 
// else {
//     console.log("db connected")
// }
