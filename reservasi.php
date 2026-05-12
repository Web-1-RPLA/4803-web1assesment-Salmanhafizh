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
    <h1>Data Reservasi</h1>
    <div style="border-bottom: 1px solid black;">
    <a href="index.php">Home</a><a href="tambahreservasi.php">Tambah Reservasi</a>
    </div>
    <table>
        
            <?php 
            
            require_once "koneksi.php";
            $sql = "SELECT * FROM reservasi ORDER BY id";
            $result = mysqli_query($conn, $sql);

            if(mysqli_num_rows($result)>0){

            ?>
            <thead>
            <tr>
                <th>ID</th>      
                <th>Tamu</th>      
                <th>Kamar</th>      
                <th>Tipe</th>      
                <th>Check-in</th>      
                <th>Check-out</th>      
                <th>Status</th>      
            </tr>
        </thead>
        <tbody></tbody>
            <?php
            while($row = mysqli_fetch_assoc($result)){
                ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['id_tamu'] ?></td>
                    <td><?= $row['id_kamar'] ?></td>
                    <td><?= $row['tanggal_checkin'] ?></td>
                    <td><?= $row['tanggal_checout'] ?></td>
                    <td><?= $row['alamat'] ?></td>
                    <td><?= $row['status'] ?></td>
                </tr>
                <?php
            }} else {?>
            
            
            <?php
                echo "Belum ada data Reservasi";
            }
            ?>
        </tbody>
    </table>

</body>
</html>