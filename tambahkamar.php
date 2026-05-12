<?php 
require_once "koneksi.php";

$sql = "SELECT tipe_kamar FROM kamar ORDER BY tipe_kamar";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result)<0){
    echo "ga ada datanya!";
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Hotel D3 RPLA Telkom University</title>
</head>
<body>
    <h1>Tambah Kamar Baru</h1>
    <form action="proseskamar.php" method="post">
        <label for="nomor_kamar">Nomor Kamar</label><br>
        <input type="text" name="nomor_kamar"><br>
        <label for="tipe_kamar">Tipe kamar</label><br>
        <select name="tipe_kamar">
            <?php 
                
                while($rowtipe = mysqli_fetch_assoc($result)){
                    ?>
                    <option value="<?= $rowtipe['tipe_kamar']?>"><?= $rowtipe[0];?>A</option>
                    <?php
                }

            ?>
        </select><br>
        <label for="harga_per_malam">Harga per malam</label><br>
        <input type="text" name="harga_per_malam"><br>
        <input type="submit" value="Simpan Tamu"><a href="index.php">Batal</a>
    </form>
</body>
</html>