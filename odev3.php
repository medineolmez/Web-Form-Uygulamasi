<form action="<?php echo $_SERVER["PHP_SELF"]; ?>" method="get">
Ürün Kodu :
<input type="text" name="ukodu">
<input type="submit" name="goster" value="GÖSTER">
</form>

<?php
include "globals.php";



if(isset($_GET["goster"])) {

    $ukodu = $_GET["ukodu"];   

    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) {
        die("Bağlantı hatası: " . $conn->connect_error);
    }
     $sql = "SELECT * FROM urunler WHERE ukodu='$ukodu'";
$result = $conn->query($sql);
    
    if($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<h3>Ürün Adı : ".$row["ad"]."</h3>";
    }
    }
    else {
    echo "Bu ürün koduna ait resim bulunamadı.";
    }

    $sql = "SELECT * FROM resimler WHERE ukodu='$ukodu'";
    $result = $conn->query($sql);
    
    if($result->num_rows > 0) {
        echo "<h3>Ürün Resimleri</h3>";

        while($row = $result->fetch_assoc()) {

            echo "<img src='".$row["resim1url"]."' width='200' style='margin:10px;'>";
            echo "<img src='".$row["resim2url"]."' width='200' style='margin:10px;'>";
        }
    }
    else {
        echo "Bu ürün koduna ait resim bulunamadı.";
    }

    $conn->close();
}
?>