<?php include("config.php"); ?>
<html>
    <head>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

        <title>pendaftran siswa baru| smk coding</title>
    </head>
    <body>
        
        <header>
            <h3>siswa yang sudah mendaftar</h3>
        </header>

        <nav>
            <a href="form-daftar.php">[+] tambah baru</a>
        </nav>

        <table class="table table-bordered" border="1">
            <thead>
                <tr>
                    <th>nomor</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Jenis Kelamin</th>
                    <th>Agama</th>
                    <th>Sekolah Asal</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>

            <?php
            $sql = "select * from calon_siswa";
            $query = mysqli_query($db, $sql);

            while($siswa = mysqli_fetch_array($query)){
                echo "<tr>";

                 echo "<td>".$siswa['id']."</td>";
                echo "<td>".$siswa['nama']."</td>";
                echo "<td>".$siswa['alamat']."</td>";
                echo "<td>".$siswa['jenis_kelamin']."</td>";
                echo "<td>".$siswa['agama']."</td>";
                echo "<td>".$siswa['sekolah_asal']."</td>";

                echo "<td>";
                echo "<a href='form-edit.php?id=".$siswa['id']."'>edit</a> | ";
                echo "<a href='hapus.php?id=".$siswa['id']."'>hapus</a>";
                echo "</td>";

                echo "</tr>";
            }

            ?>
            </tbody>
        </table>

        <p>Total: <?php echo mysqli_num_rows($query) ?></p>
        
    </body>
</html>