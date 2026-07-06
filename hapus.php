<?php 
include 'koneksi.php'; 

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = (int)$_GET['id']; 
    
    $sql = "DELETE FROM produk WHERE id_produk = $id"; 
     
    if ($conn->query($sql) === TRUE) { 
        header("Location: index.php"); 
        exit(); 
    } else { 
        echo "Error deleting record: " . $conn->error; 
    } 
} else {
    echo "Error: ID produk tidak ditentukan.";
}

$conn->close(); 
?>