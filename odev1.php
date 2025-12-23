<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="<?php echo $_SERVER["PHP_SELF"]?>" method="get">
        Ürün Kodu:<input type="text" name="urunkodu"><br>
        Ürün Adı:<input type="text" name="urunadi"><br>
        Fiyat:<input type="text" name="fiyat"><br>
        Stok:<input type="text" name="stok"><br>
        Kategori:<input type="text" name="kategori"><br>
        <input type="submit" name="kaydet" value="KAYDET"></form>

        <?php
        include "globals.php";
        if(isset($_GET["kaydet"])){
            $urunkodu=$_GET["urunkodu"];  $urunadi=$_GET["urunadi"];
            $fiyat=$_GET["fiyat"];  $stok=$_GET["stok"];
            $kategori=$_GET["kategori"];
            $conn= new mysqli($servername, $username, $password, $dbname);
            if($conn->connect_error){
                die("Bağlantı Hatası: ".$conn->connect_error);
            }
            $sql= "INSERT INTO urunler VALUES('$urunkodu','$urunadi', $fiyat, $stok, '$kategori')";
            if($conn->query($sql)===TRUE){
                echo "Kayıt Eklendi.";
            } else{
                echo "Hata: ".$sql . "<br>" . $conn->error;
            }
            $conn->close();
        }
        ?>
</body>
</html>