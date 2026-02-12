<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include_once "../config/database.php";

$method = $_SERVER['REQUEST_METHOD'];

// รองรับ CORS preflight
if ($method === 'OPTIONS') {
    http_response_code(200);
    exit();
}

switch ($method) {

    // ================= GET =================
    case 'GET':
        $sql = "SELECT * FROM products ORDER BY id DESC";
        $result = $conn->query($sql);

        $products = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }

        echo json_encode($products);
        break;

    // ================= POST =================
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));

        if (!$data || !isset($data->product_name) || !isset($data->price)) {
            http_response_code(400);
            echo json_encode(["message" => "Invalid input"]);
            exit();
        }

        $stmt = $conn->prepare("INSERT INTO products (product_name, price) VALUES (?, ?)");
        $stmt->bind_param("sd", $data->product_name, $data->price);

        if ($stmt->execute()) {
            http_response_code(201);
            echo json_encode(["message" => "Product created"]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Insert failed"]);
        }

        $stmt->close();
        break;

    // ================= PUT =================
    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));

        if (!$data || !isset($data->id) || !isset($data->product_name) || !isset($data->price)) {
            http_response_code(400);
            echo json_encode(["message" => "Invalid input"]);
            exit();
        }

        $stmt = $conn->prepare("UPDATE products SET product_name=?, price=? WHERE id=?");
        $stmt->bind_param("sdi", $data->product_name, $data->price, $data->id);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Product updated"]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Update failed"]);
        }

        $stmt->close();
        break;

    // ================= DELETE =================
    case 'DELETE':
        $data = json_decode(file_get_contents("php://input"));

        if (!$data || !isset($data->id)) {
            http_response_code(400);
            echo json_encode(["message" => "Invalid input"]);
            exit();
        }

        $stmt = $conn->prepare("DELETE FROM products WHERE id=?");
        $stmt->bind_param("i", $data->id);

        if ($stmt->execute()) {
            echo json_encode(["message" => "Product deleted"]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "Delete failed"]);
        }

        $stmt->close();
        break;

    default:
        http_response_code(405);
        echo json_encode(["message" => "Method not allowed"]);
}
