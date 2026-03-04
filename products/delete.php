<?php
header('Content-Type: application/json');
include '../config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['status' => false, 'message' => 'Method tidak diizinkan']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? null;

if (!$id) {
    http_response_code(400);
    echo json_encode(['status' => false, 'message' => 'ID wajib diisi']);
    exit();
}

$query = "DELETE FROM products WHERE id='$id'";

if (mysqli_query($conn, $query)) {
    echo json_encode(['status' => true, 'message' => 'Produk berhasil dihapus']);
} else {
    http_response_code(500);
    echo json_encode(['status' => false, 'message' => 'Gagal hapus']);
}
