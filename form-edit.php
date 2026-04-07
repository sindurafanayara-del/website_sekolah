<?php

include("config.php");

if( !isset($_GET['id']) ){
    header('Location: list-siswa.php');
}

$id = $_GET['id'];

$sql = "SELECT * FROM calon_siswa WHERE id=$id";
$query = mysqli_query($db, $sql);
$siswa = mysqli_fetch_assoc($query);

if( mysqli_num_rows($query) < 1 ){
    die("data tidak ditemukan...");
}

?>
<!doctype html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Formulir Edit Siswa | SMK Coding</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            header { background:#003366; color:#fff; padding:1rem 0; text-align:center; }
            .form-container { margin-top:1.5rem; }
        </style>
    </head>

    <body>
        <header>
            <h3 class="mb-0">Formulir Edit Siswa</h3>
        </header>

        <div class="container form-container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <form action="proses-edit.php?id=<?php echo $id; ?>" method="post">

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Lengkap</label>
                            <input type="text" class="form-control" id="nama" name="nama" value="<?php echo htmlspecialchars($siswa['nama']); ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" required><?php echo htmlspecialchars($siswa['alamat']); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_laki" value="laki-laki" <?php echo ($siswa['jenis_kelamin']==='laki-laki')? 'checked' : ''; ?>>
                                <label class="form-check-label" for="jk_laki">Laki-laki</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="jenis_kelamin" id="jk_perempuan" value="perempuan" <?php echo ($siswa['jenis_kelamin']==='perempuan')? 'checked' : ''; ?>>
                                <label class="form-check-label" for="jk_perempuan">Perempuan</label>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="agama" class="form-label">Agama</label>
                            <select class="form-select" id="agama" name="agama" required>
                                <option value="">Pilih Agama</option>
                                <option value="islam" <?php echo ($siswa['agama']==='islam')? 'selected' : ''; ?>>Islam</option>
                                <option value="kristen" <?php echo ($siswa['agama']==='kristen')? 'selected' : ''; ?>>Kristen</option>
                                <option value="hindu" <?php echo ($siswa['agama']==='hindu')? 'selected' : ''; ?>>Hindu</option>
                                <option value="budha" <?php echo ($siswa['agama']==='budha')? 'selected' : ''; ?>>Budha</option>
                                <option value="lainnya" <?php echo ($siswa['agama']==='lainnya')? 'selected' : ''; ?>>Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="sekolah_asal" class="form-label">Sekolah Asal</label>
                            <input type="text" class="form-control" id="sekolah_asal" name="sekolah_asal" value="<?php echo htmlspecialchars($siswa['sekolah_asal']); ?>" required>
                        </div>

                        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                        <a href="list-siswa.php" class="btn btn-secondary ms-2">Batal</a>

                    </form>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
