<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Hotel D3 RPLA Telkom University</title>
</head>
<body>


    <h1>Tambah Tamu Baru</h1>
    <form action="prosesTamu.php" method="post">
        <label for="nama">Nama Lengkap</label><br>
        <input type="text" name="nama"><br>
        <label for="no_ktp">No KTP</label><br>
        <input type="text" name="no_ktp"><br>
        <label for="no_hp">No HP</label><br>
        <input type="text" name="no_hp"><br>
        <label for="alamat">Alamat</label><br>
        <input type="text" name="alamat"><br>
        <input type="submit" value="Simpan Tamu"><a href="index.php">Batal</a>
    </form>
</body>
</html>