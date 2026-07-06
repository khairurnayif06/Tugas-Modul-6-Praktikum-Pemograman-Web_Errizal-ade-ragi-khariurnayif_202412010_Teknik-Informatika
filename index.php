<!DOCTYPE html> 
<html> 
<head> 
    <title>Data Produk Toko Online</title> 
</head> 
<body> 
    <h2>Daftar Produk Toko Online</h2> 
    <a href="tambah.php">Tambah Produk Baru</a> 
    <br><br> 

    <table border="1" cellpadding="5" cellspacing="0"> 
        <thead> 
            <tr> 
                <th>ID Produk</th> 
                <th>Nama Produk</th> 
                <th>Harga</th> 
                <th>Stok</th> 
                <th>Aksi</th> 
            </tr> 
        </thead> 
        <tbody> 
            <?php 
            include 'koneksi.php'; 
            
            $sql = "SELECT id_produk, nama_produk, harga, stok FROM produk"; 
            $result = $conn->query($sql); 
  
            if ($result && $result->num_rows > 0) { 
                while ($db_row = $result->fetch_assoc()) { 
                    // Mengubah semua key array menjadi huruf kecil agar aman dari error case-sensitive
                    $row = array_change_key_case($db_row, CASE_LOWER);

                    echo "<tr>"; 
                    echo "<td>" . $row["id_produk"] . "</td>"; 
                    echo "<td>" . $row["nama_produk"] . "</td>"; 
                    echo "<td>Rp " . number_format($row["harga"], 0, ',', '.') . "</td>"; 
                    echo "<td>" . $row["stok"] . "</td>"; 
                    echo "<td>";
                    echo "<a href='edit.php?id=" . $row["id_produk"] . "'>Edit</a> | ";
                    echo "<a href='hapus.php?id=" . $row["id_produk"] . "' onclick='return confirm(\"Apakah Anda yakin ingin menghapus produk ini?\")'>Hapus</a>";
                    echo "</td>"; 
                    echo "</tr>"; 
                } 
            } else {
                echo "<tr><td colspan='5'>Tidak ada data produk.</td></tr>"; 
            } 
            $conn->close(); 
            ?> 
        </tbody> 
    </table> 
</body> 
</html>