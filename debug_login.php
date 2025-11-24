<?php
include 'koneksi.php';

echo "<h3>Debug Login System</h3>";

// 1. Test koneksi
echo "1. Koneksi database: " . ($conn ? "✅ BERHASIL" : "❌ GAGAL") . "<br>";

// 2. Cek tabel users
$result = $conn->query("SHOW TABLES LIKE 'users'");
echo "2. Tabel users: " . ($result->num_rows > 0 ? "✅ ADA" : "❌ TIDAK ADA") . "<br>";

// 3. Cek user admin
$result = $conn->query("SELECT * FROM users WHERE username = 'admin'");
if ($result && $result->num_rows > 0) {
    $user = $result->fetch_assoc();
    echo "3. User admin: ✅ DITEMUKAN<br>";
    echo "   - ID: " . $user['id'] . "<br>";
    echo "   - Username: " . $user['username'] . "<br>";
    echo "   - Password Hash: " . $user['password'] . "<br>";
    
    // 4. Test password
    $test_password = 'admin123';
    if (password_verify($test_password, $user['password'])) {
        echo "4. Password 'admin123': ✅ VALID<br>";
    } else {
        echo "4. Password 'admin123': ❌ TIDAK VALID<br>";
        
        // Coba hash baru
        $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
        echo "   - Hash baru: " . $new_hash . "<br>";
        
        // Update password
        $conn->query("UPDATE users SET password = '$new_hash' WHERE username = 'admin'");
        echo "   - ✅ Password diperbarui!<br>";
    }
} else {
    echo "3. User admin: ❌ TIDAK DITEMUKAN<br>";
    
    // Buat user admin
    $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO users (username, password) VALUES ('admin', '$password_hash')");
    echo "   - ✅ User admin dibuat!<br>";
}

$conn->close();
?>