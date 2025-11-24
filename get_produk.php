<?php
session_start();
include 'koneksi.php';

$query = "SELECT * FROM produk ORDER BY id DESC";
$result = $conn->query($query);

$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}

echo json_encode($products);
$conn->close();
?>