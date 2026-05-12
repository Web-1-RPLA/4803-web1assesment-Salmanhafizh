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
    <h1>Edit Data Kamar</h1>
    <?php 
        require_once "koneksi.php";

        $id = mysqli_real_escape_string($conn, trim($_GET['id']));
        $sql = "SELECT * FROM kamar WHERE id='$id'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        ?>
    <form action="proseskamar.php" method="post">
        <label for="nomor_kamar">Nomor Kamar</label><br>
        <input type="text" name="nomor_kamar" value="<?= $row['nomor_kamar'] ?>"><br>
        <label for="tipe_kamar">Tipe kamar</label><br>
        <select name="tipe_kamar">
            <option value="Single">Single</option>
            <option value="Double">Double</option>
            <option value="Suite">Suite</option>
        </select><br>
        <label for="harga_per_malam">Harga per malam</label><br>
        <input type="text" name="harga_per_malam" value="<?= $row['harga_per_malam'] ?>"><br>
        <input type="submit" value="Simpan Tamu"><a href="index.php">Batal</a>
    </form>
</body>
</html>