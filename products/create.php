<?php
header('Content-Type: application/json');
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => false, 'message' => 'Gunakan method POST']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['name'], $input['category'], $input['price'], $input['stock'])) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'Data tidak lengkap']);
    exit();
}

$name = $input['name'];
$category = $input['category'];
$price = $input['price'];
$stock = $input['stock'];
$description = $input['description'] ?? null;
$image = $input['image'] ?? null;

$query = "INSERT INTO products
(name, category, price, stock, description, image)
VALUES ('$name','$category','$price','$stock','$description','$image')";

if (mysqli_query($conn, $query)) {
    echo json_encode(['status' => true, 'message' => 'Produk berhasil ditambahkan']);
} else {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Gagal menambahkan produk']);
}
