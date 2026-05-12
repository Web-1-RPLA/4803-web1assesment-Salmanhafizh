<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Hotel D3 RPLA Telkom University</title>
</head>
<body>
    <h1>Edit Data Tamu</h1>
        <?php 
        require_once "koneksi.php";

        $id = mysqli_real_escape_string($conn, trim($_GET['id']));
        $sql = "SELECT * FROM tamu WHERE id='$id'";
        $result = mysqli_query($conn, $sql);
        $row = mysqli_fetch_assoc($result);

        ?>
    <form action="prosesedittamu.php?id=<?= $row['id'] ?>" method="post">
        <label for="nama">Nama Lengkap</label><br>
        <input type="text" name="nama" value="<?= $row['nama'] ?>"><br>
        <label for="no_ktp">No KTP</label><br>
        <input type="text" name="no_ktp" value="<?= $row['no_ktp'] ?>"><br>
        <label for="no_hp">No HP</label><br>
        <input type="text" name="no_hp" value="<?= $row['no_hp'] ?>"><br>
        <label for="alamat">Alamat</label><br>
        <input type="text" name="alamat" value="<?= $row['alamat'] ?>"><br>
        <input type="submit" value="Simpan Tamu"><a href="tamu.php">Batal</a>
    </form>
</body>
</html>