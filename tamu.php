<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel D3 RPLA Telkom University</title>
    <script>
        function confirmationDelete(id){
            if(confirm("Yakin ingin menghapus?")){
                window.location.href = "hapustamu.php?id=" + id;
            }
        }
        
    </script>
</head>
<body>
    <h1>Data Tamu</h1>
    <div style="border-bottom: 1px solid black;">
    <a href="index.php">Home</a><a href="tambahTamu.php">Tambah Tamu</a>
    </div>
    <table>
        
            <?php 
            
            require_once "koneksi.php";
            $sql = "SELECT * FROM tamu ORDER BY id";
            $result = mysqli_query($conn, $sql);

            if(mysqli_num_rows($result)>0){

            ?>
            <thead>
            <tr>
                <th>ID</th>      
                <th>Nama</th>      
                <th>No KTP</th>      
                <th>No HP</th>      
                <th>Alamat</th>      
                <th>Aksi</th>      
            </tr>
        </thead>
        <tbody>
            <?php
            while($row = mysqli_fetch_assoc($result)){
                ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['no_ktp'] ?></td>
                    <td><?= $row['no_hp'] ?></td>
                    <td><?= $row['alamat'] ?></td>
                    <td><a href="edittamu.php?id=<?= $row['id']?>">Edit</a> <a href="#" onclick="confirmationDelete(<?= $row['id'] ?>)">Delete</a></td>
                </tr>
                <?php
            }} else {?>
            
            
            <?php
                echo "Belum ada data tamu";
            }
            ?>
        </tbody>
    </table>

</body>
</html>