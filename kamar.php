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
    <h1>Data kamar</h1>
    <div style="border-bottom: 1px solid black;">
    <a href="index.php">Home</a><a href="tambahkamar.php">Tambah Kamar</a>
</div>
  <?php 
            
            require_once "koneksi.php";
            $sql = "SELECT * FROM kamar ORDER BY id";
            $result = mysqli_query($conn, $sql);

            if(mysqli_num_rows($result)>0){

            ?>
            <thead>
            <tr>
                <th>ID</th>      
                <th>Nomor kamar</th>      
                <th>Tipe Kamar</th>      
                <th>Harga Per Malam</th>      
                <th>Status</th>      
                <th>Aksi</th>      
            </tr>
        </thead>
        <tbody>

        <?php 
            while($row = mysqli_fetch_assoc($result)){
                ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['nomor_kamar'] ?></td>
                    <td><?= $row['tipe_kamar'] ?></td>
                    <td><?= $row['harga_per_malam'] ?></td>
                    <td><?= $row['status'] ?></td>
                    <td><a href="editkamar.php?id=<?= $row['id']?>">Edit</a> <a href="#" onclick="confirmationDelete(<?= $row['id'] ?>)">Delete</a></td>
                </tr>
              
            <?php
            }} else {?>
            
            
            <?php
                echo "Belum ada data kamar";
            }
            ?>
        </tbody>
    </table>

</body>
</html>