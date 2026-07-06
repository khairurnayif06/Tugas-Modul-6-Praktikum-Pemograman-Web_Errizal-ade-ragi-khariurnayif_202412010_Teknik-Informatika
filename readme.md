## Absensi
- nama : Errizal ade ragil khariurnayif
- nim : 202412010
- jurusan : Teknik Informatika

## Penjelasan Tugas Project Modul 6
Tugas Project Modul 6 ini merupakan sebuah program yang dibuat menggunakan bahasa pemograman PHP beserta database yang dibuat di aplikasi Laragon dengan nama database [db_toko] serta nama tabel [produk]. pada database memiliki beberapa kolom supaya item yang diinput dapat masuk ke dalam database serta terhubung ke dalam database, di tabel [produk] terdiri dari id_produk, nama_produk, harga, dan stock. dan pada project ini memiliki code yang saling terhubung satu dengan yang lain dan terhubung juga ke dalam database.

## Penjelasan Code

[koneksi.php]
```php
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
```
code di atas berfungsi sebagai penghubung antara aplikasi atau project PHP dengan database MySQL. Pada kode tersebut ditentukan informasi koneksi, yaitu nama server (localhost), username (root), password, dan nama database (db_toko). Selanjutnya, fungsi new mysqli() digunakan untuk membuat koneksi ke database. Jika koneksi berhasil, maka seluruh proses dalam project dapat mengakses, menyimpan, mengubah, maupun menghapus data pada database tersebut. Namun, apabila koneksi gagal, program akan menampilkan pesan "Koneksi gagal" beserta penyebabnya sehingga memudahkan proses pengecekan dan perbaikan kesalahan.

[index.php]
```php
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
```
code di atas berfungsi sebagai halaman utama untuk menampilkan daftar produk yang tersimpan pada database db_toko dalam bentuk tabel. Pada bagian awal, file koneksi.php dipanggil menggunakan include agar halaman dapat terhubung dengan database. Selanjutnya, perintah SQL SELECT id_produk, nama_produk, harga, stok FROM produk digunakan untuk mengambil seluruh data produk dari tabel produk. Data yang berhasil diambil kemudian diproses menggunakan perulangan while sehingga setiap baris data ditampilkan ke dalam tabel HTML. Fungsi array_change_key_case() digunakan untuk mengubah seluruh nama indeks array menjadi huruf kecil agar terhindar dari kesalahan yang disebabkan oleh perbedaan penulisan huruf besar dan kecil (case-sensitive). Selain itu, fungsi number_format() digunakan untuk menampilkan nilai harga dalam format mata uang Rupiah agar lebih mudah dibaca. Pada setiap data produk juga tersedia tombol Edit untuk mengubah data dan Hapus untuk menghapus data, yang dilengkapi dengan kotak konfirmasi (confirm()) agar pengguna tidak menghapus data secara tidak sengaja. Apabila tidak terdapat data pada tabel produk, maka sistem akan menampilkan pesan "Tidak ada data produk.". Setelah seluruh proses selesai, koneksi ke database ditutup menggunakan $conn->close() untuk mengakhiri penggunaan sumber daya database.

[tambah.php]
```php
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
```
code di atas berfungsi sebagai halaman untuk menambahkan data produk baru ke dalam tabel produk pada database db_toko. Pada bagian awal, file koneksi.php dipanggil menggunakan include agar halaman dapat terhubung dengan database. Selanjutnya, program memeriksa apakah form telah dikirim menggunakan metode POST melalui kondisi $_SERVER["REQUEST_METHOD"] == "POST". Jika form telah dikirim, data nama produk, harga, dan stok akan diambil dari input pengguna, kemudian nilai harga dan stok dikonversi menjadi tipe data integer menggunakan (int) untuk memastikan data yang disimpan berupa angka. Setelah itu, perintah SQL INSERT INTO digunakan untuk menyimpan data baru ke dalam tabel produk dengan urutan kolom yang sesuai, yaitu nama_produk, harga, dan stok. Jika proses penyimpanan berhasil, pengguna akan otomatis dialihkan ke halaman index.php menggunakan fungsi header("Location: index.php"). Namun, apabila terjadi kesalahan, sistem akan menampilkan pesan error beserta penyebabnya untuk memudahkan proses perbaikan. Setelah proses selesai, koneksi ke database ditutup menggunakan $conn->close(). Pada bagian HTML, dibuat sebuah form yang terdiri dari input Nama Produk, Harga, dan Stok, yang semuanya wajib diisi (required). Form tersebut menggunakan metode POST dan akan mengirimkan data ke halaman tambah.php untuk diproses, serta menyediakan tombol Simpan untuk menyimpan data dan tombol Kembali untuk kembali ke halaman daftar produk.

[hapus.php]
```php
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
```
code di atas berfungsi untuk menghapus data produk dari tabel produk pada database db_toko berdasarkan ID produk yang dipilih oleh pengguna. Pada bagian awal, file koneksi.php dipanggil menggunakan include agar halaman dapat terhubung dengan database. Selanjutnya, program memeriksa apakah parameter id telah dikirim melalui metode GET menggunakan kondisi isset($_GET['id']) dan memastikan nilainya tidak kosong. Nilai id kemudian dikonversi menjadi tipe data integer menggunakan (int) untuk memastikan data yang diproses berupa angka. Setelah itu, perintah SQL DELETE FROM produk WHERE id_produk = $id dijalankan untuk menghapus data produk yang memiliki ID sesuai dengan nilai yang diterima. Apabila proses penghapusan berhasil, pengguna akan otomatis diarahkan kembali ke halaman index.php menggunakan fungsi header("Location: index.php"). Namun, jika terjadi kesalahan saat menghapus data, sistem akan menampilkan pesan error beserta penyebabnya. Jika parameter id tidak ditemukan atau tidak dikirim, sistem akan menampilkan pesan "Error: ID produk tidak ditentukan." sebagai pemberitahuan bahwa data yang akan dihapus tidak dapat diidentifikasi. Setelah seluruh proses selesai, koneksi ke database ditutup menggunakan $conn->close() untuk mengakhiri penggunaan sumber daya database.

[edit.php]
```php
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
```
code di atas berfungsi sebagai halaman untuk mengubah atau memperbarui data produk yang terdapat pada tabel produk di database db_toko. Pada bagian awal, file koneksi.php dipanggil menggunakan include agar halaman dapat terhubung dengan database. Program memiliki dua proses utama, yaitu menampilkan data lama ke dalam form dan memperbarui data setelah form dikirim. Pada proses pertama, sistem memeriksa apakah parameter id telah dikirim melalui metode GET. Jika tersedia, perintah SQL SELECT * FROM produk WHERE id_produk = $id digunakan untuk mengambil data produk berdasarkan ID yang dipilih. Data yang berhasil diambil kemudian diubah menjadi huruf kecil menggunakan fungsi array_change_key_case() agar terhindar dari kesalahan akibat perbedaan penulisan huruf besar dan kecil (case-sensitive), lalu ditampilkan pada setiap kolom input sehingga pengguna dapat melihat dan mengedit data yang sudah ada. Apabila data dengan ID tersebut tidak ditemukan, sistem akan menampilkan pesan kesalahan. Pada proses kedua, ketika form dikirim menggunakan metode POST, program akan memeriksa keberadaan id_produk yang dikirim melalui input tersembunyi (hidden). Selanjutnya, data nama produk, harga, dan stok diambil dari form, kemudian nilai harga dan stok dikonversi menjadi tipe data integer menggunakan (int). Setelah itu, perintah SQL UPDATE digunakan untuk memperbarui data produk sesuai dengan ID yang dipilih. Jika proses pembaruan berhasil, pengguna akan otomatis diarahkan kembali ke halaman index.php menggunakan fungsi header("Location: index.php"). Namun, jika terjadi kesalahan, sistem akan menampilkan pesan error beserta penyebabnya. Pada bagian HTML, dibuat sebuah form yang telah terisi dengan data produk sebelumnya sehingga pengguna hanya perlu mengubah informasi yang diinginkan. Fungsi htmlspecialchars() digunakan pada setiap nilai input untuk mencegah karakter khusus ditampilkan sebagai kode HTML sehingga meningkatkan keamanan aplikasi. Form juga menyediakan tombol Update untuk menyimpan perubahan dan tombol Batal untuk kembali ke halaman daftar produk tanpa melakukan perubahan.

## Kesimpulan
Berdasarkan keseluruhan kode yang telah dibuat, dapat disimpulkan bahwa aplikasi tersebut merupakan implementasi dasar operasi CRUD (Create, Read, Update, Delete) menggunakan bahasa pemrograman PHP dan database MySQL. File koneksi.php berfungsi sebagai penghubung antara aplikasi dengan database db_toko, sedangkan index.php digunakan untuk menampilkan seluruh data produk dalam bentuk tabel. File tambah.php berfungsi untuk menambahkan data produk baru ke dalam database, edit.php digunakan untuk mengubah data produk yang telah tersimpan, dan hapus.php berfungsi untuk menghapus data produk berdasarkan ID yang dipilih. Seluruh proses dilakukan melalui perintah SQL seperti SELECT, INSERT, UPDATE, dan DELETE, sehingga pengguna dapat mengelola data produk secara lengkap. Dengan adanya pembagian fungsi pada setiap file, struktur program menjadi lebih terorganisir, mudah dipahami, dan memudahkan proses pengelolaan data pada aplikasi toko online sederhana.