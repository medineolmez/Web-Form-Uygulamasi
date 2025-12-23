<link href="stil.css" rel="stylesheet">
<?php
include "globals.php";
$conn = new mysqli($servername, $username, $password, $dbname);
if($conn->connect_error){
    die("Bağlantı Hatası: ".$conn->connect_error);
}
$sql ="SELECT * FROM urunler";
$result = $conn->query($sql);
if ($result ->num_rows > 0){
    echo "<table><tr><th>Ürün Kodu</th><th>Ürün Adı</th><th>Fiyat</th><th>Stok</th><th>Kategori</th></tr>";
    while($row = $result->fetch_assoc()){
        echo "<tr><td>" .$row["ukodu"] . "</td><td>" . $row["ad"]
        . "</td><td>" .$row["fiyat"] . "</td><td>" .$row["stok"] . "</td><td>" . $row["kategori"] . "</td></tr>";
    }
    echo "</table>";
} else {
    echo "Kayıt Bulunamadı.";
}
$conn->close();
?>

