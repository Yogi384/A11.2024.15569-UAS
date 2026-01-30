<?php

include "koneksi.php";

echo "<h1 style='text-align:center;font-family:Arial;'>🔍 TEST CONNECTION & FEATURES</h1>";
echo "<hr>";

echo "<h2>1. Test Koneksi Database</h2>";
if ($conn) {
    echo "<p style='color:green;'> Koneksi database BERHASIL!</p>";
} else {
    echo "<p style='color:red;'> Koneksi database GAGAL: " . mysqli_connect_error() . "</p>";
    die();
}

echo "<h2>2. Test Tabel User (SOAL 2)</h2>";
$check_user = mysqli_query($conn, "SHOW COLUMNS FROM user LIKE 'foto'");
if (mysqli_num_rows($check_user) > 0) {
    echo "<p style='color:green;'> Kolom 'foto' di tabel user sudah ada</p>";
} else {
    echo "<p style='color:red;'> Kolom 'foto' di tabel user belum ada. Jalankan ALTER TABLE!</p>";
}

$user_query = mysqli_query($conn, "SELECT * FROM user");
echo "<p><strong>Total User:</strong> " . mysqli_num_rows($user_query) . "</p>";
echo "<table border='1' cellpadding='5' style='border-collapse:collapse;'>";
echo "<tr><th>ID</th><th>Username</th><th>Password</th><th>Foto</th></tr>";
while ($user = mysqli_fetch_array($user_query)) {
    echo "<tr>";
    echo "<td>" . $user['id'] . "</td>";
    echo "<td>" . $user['username'] . "</td>";
    echo "<td>" . $user['password'] . "</td>";
    echo "<td>" . $user['foto'] . "</td>";
    echo "</tr>";
}
echo "</table>";

$check_april = mysqli_query($conn, "SELECT * FROM user WHERE username='april' AND password='april'");
if (mysqli_num_rows($check_april) > 0) {
    echo "<p style='color:green;'> User 'april' dengan password 'april' sudah ada</p>";
} else {
    echo "<p style='color:red;'> User 'april' belum ada atau password salah. Jalankan INSERT!</p>";
}

echo "<h2>3. Test Tabel Gallery (SOAL 1)</h2>";
$check_gallery_table = mysqli_query($conn, "SHOW TABLES LIKE 'gallery'");
if (mysqli_num_rows($check_gallery_table) > 0) {
    echo "<p style='color:green;'> Tabel 'gallery' sudah ada</p>";
    
    $gallery_query = mysqli_query($conn, "SELECT * FROM gallery");
    echo "<p><strong>Total Gallery:</strong> " . mysqli_num_rows($gallery_query) . "</p>";
    
    if (mysqli_num_rows($gallery_query) > 0) {
        echo "<table border='1' cellpadding='5' style='border-collapse:collapse;'>";
        echo "<tr><th>ID</th><th>Judul</th><th>Deskripsi</th><th>Gambar</th><th>Tanggal</th></tr>";
        while ($gallery = mysqli_fetch_array($gallery_query)) {
            echo "<tr>";
            echo "<td>" . $gallery['id'] . "</td>";
            echo "<td>" . $gallery['judul'] . "</td>";
            echo "<td>" . $gallery['deskripsi'] . "</td>";
            echo "<td>" . $gallery['gambar'] . "</td>";
            echo "<td>" . $gallery['tanggal'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color:orange;'>⚠️ Tabel gallery kosong. Insert sample data!</p>";
    }
} else {
    echo "<p style='color:red;'> Tabel 'gallery' belum ada. Jalankan CREATE TABLE!</p>";
}

// Test : Tabel Mahasiswa
echo "<h2>4. Test Tabel Mahasiswa</h2>";
$mahasiswa_query = mysqli_query($conn, "SELECT * FROM mahasiswa");
echo "<p><strong>Total Mahasiswa:</strong> " . mysqli_num_rows($mahasiswa_query) . "</p>";

// Test : Folder Upload
echo "<h2>5. Test Folder Upload (SOAL 1 & 2)</h2>";
if (file_exists('uploads')) {
    echo "<p style='color:green;'> Folder 'uploads/' sudah ada</p>";
} else {
    echo "<p style='color:red;'> Folder 'uploads/' belum ada. Buat folder ini!</p>";
}

if (file_exists('uploads/profile')) {
    echo "<p style='color:green;'> Folder 'uploads/profile/' sudah ada</p>";
} else {
    echo "<p style='color:red;'> Folder 'uploads/profile/' belum ada. Buat folder ini!</p>";
}

// Test : File Default Avatar
echo "<h2>6. Test File Default Avatar (SOAL 2)</h2>";
if (file_exists('default-avatar.png')) {
    echo "<p style='color:green;'> File 'default-avatar.png' sudah ada</p>";
} else {
    echo "<p style='color:red;'> File 'default-avatar.png' belum ada. Download gambar avatar default!</p>";
}

// Test : File PHP yang Diperlukan
echo "<h2>7. Test File PHP yang Diperlukan</h2>";
$required_files = [
    'gallery.php' => 'SOAL 1 - Halaman manajemen gallery',
    'gallery_action.php' => 'SOAL 1 - Handler AJAX untuk gallery',
    'profile.php' => 'SOAL 2 - Halaman manajemen profile',
    'admin.php' => 'SOAL 3 - Dashboard dengan statistics',
    'index.php' => 'SOAL 1 - Homepage dengan carousel dinamis'
];

foreach ($required_files as $file => $description) {
    if (file_exists($file)) {
        echo "<p style='color:green;'> $file - $description</p>";
    } else {
        echo "<p style='color:red;'> $file - $description (FILE TIDAK ADA!)</p>";
    }
}

// Test : Statistics untuk Dashboard
echo "<h2>8. Test Statistics untuk Dashboard (SOAL 3)</h2>";
$count_mahasiswa = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM mahasiswa"));
$count_gallery = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM gallery"));
$count_user = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM user"));

echo "<div style='background:#f0f0f0;padding:20px;border-radius:10px;'>";
echo "<h3>Dashboard Statistics:</h3>";
echo "<p> Total Data Mahasiswa: <strong>$count_mahasiswa</strong></p>";
echo "<p> Total Data Gallery: <strong>$count_gallery</strong></p>";
echo "<p> Total User: <strong>$count_user</strong></p>";
echo "</div>";

echo "<hr>";
echo "<h2 style='text-align:center;'> RINGKASAN TEST</h2>";
echo "<div style='text-align:center;font-size:18px;'>";

$all_ok = true;

if (!$conn) $all_ok = false;
if (mysqli_num_rows($check_user) == 0) $all_ok = false;
if (mysqli_num_rows($check_april) == 0) $all_ok = false;
if (mysqli_num_rows($check_gallery_table) == 0) $all_ok = false;
if (!file_exists('uploads')) $all_ok = false;
if (!file_exists('uploads/profile')) $all_ok = false;
if (!file_exists('default-avatar.png')) $all_ok = false;
if (!file_exists('gallery.php')) $all_ok = false;
if (!file_exists('gallery_action.php')) $all_ok = false;
if (!file_exists('profile.php')) $all_ok = false;

if ($all_ok) {
    echo "<p style='color:green;font-size:24px;'> <strong>SEMUA TEST BERHASIL!</strong></p>";
    echo "<p>Website siap digunakan dan di-submit!</p>";
} else {
    echo "<p style='color:red;font-size:24px;'> <strong>ADA BEBERAPA MASALAH!</strong></p>";
    echo "<p>Periksa item yang berwarna merah di atas dan perbaiki.</p>";
}

echo "</div>";

echo "<hr>";
echo "<p style='text-align:center;color:#666;'><small> HAPUS FILE test_connection.php SETELAH SELESAI TESTING!</small></p>";
?>

<style>
    body {
        font-family: Arial, sans-serif;
        max-width: 1200px;
        margin: 20px auto;
        padding: 20px;
        background: #f5f5f5;
    }
    h1, h2 {
        color: #333;
    }
    table {
        width: 100%;
        margin: 10px 0;
        background: white;
    }
    th {
        background: #ff003c;
        color: white;
        padding: 10px;
    }
    td {
        padding: 8px;
    }
    tr:nth-child(even) {
        background: #f9f9f9;
    }
</style>