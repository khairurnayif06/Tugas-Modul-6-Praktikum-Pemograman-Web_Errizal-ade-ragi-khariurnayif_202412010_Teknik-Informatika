<?php 
include 'koneksi.php'; 

// Cek apakah form sudah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama_produk = $_POST['nama_produk']; 
    $harga       = (int)$_POST['harga']; 
    $stok        = (int)$_POST['stok']; 

    // PASTIKAN URUTAN DI SINI SAMA: nama_produk (varchar), harga (int), stok (int)
    $sql = "INSERT INTO produk (nama_produk, harga, stok) VALUES ('$nama_produk', $harga, $stok)"; 

    if ($conn->query($sql) === TRUE) { 
        header("Location: index.php"); 
        exit(); 
    } else { 
        echo "Error: " . $sql . "<br>" . $conn->error; 
    } 
    $conn->close();
}
?>

<!DOCTYPE html> 
<html> 
<head> 
    <title>Tambah Produk</title> 
</head> 
<body> 
    <h2>Form Tambah Produk Baru</h2> 
    <form action="tambah.php" method="post"> 
        <label>Nama Produk:</label><br>
        <input type="text" name="nama_produk" required><br><br> 
        
        <label>Harga (Rp):</label><br>
        <input type="number" name="harga" required><br><br> 
        
        <label>Stok:</label><br>
        <input type="number" name="stok" required><br><br> 
        
        <input type="submit" value="Simpan"> 
        <a href="index.php">Kembali</a>
    </form> 
</body> 
</html>