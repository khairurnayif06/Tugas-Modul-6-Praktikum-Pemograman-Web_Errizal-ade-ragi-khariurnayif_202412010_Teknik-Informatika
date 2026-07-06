<?php 
$servername = "localhost"; 
$username   = "root";      
$password   = "";          
$dbname     = "db_toko"; // Menggunakan database baru sesuai ketentuan

// Membuat koneksi 
$conn = new mysqli($servername, $username, $password, $dbname); 

// Memeriksa koneksi 
if ($conn->connect_error) { 
    die("Koneksi gagal: " . $conn->connect_error); 
}
?>