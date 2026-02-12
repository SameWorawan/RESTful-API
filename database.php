<?php
$host = "localhost";
$username = "it65040233129";
$password = "D1G2W8A3";
$db = "it65040233129";

$conn = new mysqli($host, $username, $password, $db);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode([
        "status" => 500,
        "message" => "Database connection failed"
    ]);
    exit();
}

$conn->set_charset("utf8");
