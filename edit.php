<?php 
include 'koneksi.php'; 

// Logika 1: Menangkap ID di URL untuk memuat data lama ke Form
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = (int)$_GET['id']; 
    $sql = "SELECT * FROM produk WHERE id_produk = $id"; 
    $result = $conn->query($sql); 

    if ($result && $result->num_rows > 0) {
        $db_row = $result->fetch_assoc(); 
        $row = array_change_key_case($db_row, CASE_LOWER);
    } else {
        die("Error: Data produk tidak ditemukan di database.");
    }
} 

// Logika 2: Memproses update data ketika Form disubmit (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!isset($_POST['id_produk']) || empty($_POST['id_produk'])) {
        die("Error: ID produk tidak ditemukan untuk proses update.");
    }

    $id_produk   = (int)$_POST['id_produk']; 
    $nama_produk = $_POST['nama_produk']; 
    $harga       = (int)$_POST['harga']; 
    $stok        = (int)$_POST['stok']; 

    $sql = "UPDATE produk SET 
            nama_produk = '$nama_produk', 
            harga = $harga, 
            stok = $stok 
            WHERE id_produk = $id_produk"; 

    if ($conn->query($sql) === TRUE) { 
        header("Location: index.php"); 
        exit(); 
    } else { 
        echo "Error updating record: " . $conn->error; 
    } 
    $conn->close(); 
    exit();
}
?> 

<!DOCTYPE html> 
<html> 
<head> 
    <title>Edit Produk</title> 
</head> 
<body> 
    <h2>Form Edit Data Produk</h2> 
    
    <form action="edit.php" method="post"> 
        <input type="hidden" name="id_produk" value="<?php echo htmlspecialchars($row['id_produk'] ?? ''); ?>"> 
        
        <label>Nama Produk:</label><br>
        <input type="text" name="nama_produk" value="<?php echo htmlspecialchars($row['nama_produk'] ?? ''); ?>" required><br><br> 
        
        <label>Harga (Rp):</label><br>
        <input type="number" name="harga" value="<?php echo htmlspecialchars($row['harga'] ?? ''); ?>" required><br><br> 
        
        <label>Stok:</label><br>
        <input type="number" name="stok" value="<?php echo htmlspecialchars($row['stok'] ?? ''); ?>" required><br><br> 
        
        <input type="submit" value="Update"> 
        <a href="index.php">Batal</a>
    </form> 
</body> 
</html>