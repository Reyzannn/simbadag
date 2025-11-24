<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data dari form
    $nama = trim($_POST['nama']);
    $kode = trim($_POST['kode']);
    $kategori = trim($_POST['kategori']);
    $satuan = trim($_POST['satuan']);
    $stok = intval($_POST['stok']);
    $stok_min = intval($_POST['stokMin']);
    $harga = intval($_POST['harga']);

    // Validasi data
    if (empty($nama) || empty($kode)) {
        echo "error";
        exit;
    }

    // Cek apakah kode produk sudah ada
    $check = $conn->prepare("SELECT id FROM produk WHERE kode = ?");
    $check->bind_param("s", $kode);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "duplicate";
        exit;
    }

    // Set default values jika kosong
    if (empty($kategori)) $kategori = 'Umum';
    if (empty($satuan)) $satuan = 'pcs';
    if ($stok < 0) $stok = 0;
    if ($stok_min < 0) $stok_min = 0;
    if ($harga < 0) $harga = 0;

    // Simpan ke database
    $stmt = $conn->prepare("INSERT INTO produk (nama, kode, kategori, satuan, stok, stok_min, harga) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssiii", $nama, $kode, $kategori, $satuan, $stok, $stok_min, $harga);

    if ($stmt->execute()) {
        echo "success";
    } else {
        echo "error";
    }

    $stmt->close();
    $check->close();
    $conn->close();
} else {
    echo "invalid_method";
}
?>