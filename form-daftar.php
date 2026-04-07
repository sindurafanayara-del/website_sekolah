<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Formulir Pendaftaran Siswa Baru | SMK Coding</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                background-color: #f8f9fa;
                padding: 2rem 0;
            }

            header {
                background-color: #003366;
                color: white;
                padding: 2rem 0;
                margin-bottom: 2rem;
            }

            header h3 {
                text-align: center;
                font-weight: 600;
            }

            .form-container {
                background-color: white;
                padding: 2rem;
                border-radius: 10px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            }

            .form-group {
                margin-bottom: 1.5rem;
            }

            label {
                font-weight: 500;
                margin-bottom: 0.5rem;
            }

            .btn-submit {
                width: 100%;
                padding: 0.75rem;
                font-weight: 600;
            }
        </style>
    </head>

    <body>
        <header>
            <h3>Formulir Pendaftaran Siswa Baru</h3>
        </header>

        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="form-container">
                        <form action="proses-pendaftaran.php" method="post">

                            <div class="form-group">
                                <label for="nama" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama" id="nama" placeholder="Masukkan nama lengkap" required />
                            </div>

                            <div class="form-group">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea class="form-control" name="alamat" id="alamat" rows="3" required></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Jenis Kelamin</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="laki_laki" value="laki-laki" required>
                                    <label class="form-check-label" for="laki_laki">
                                        Laki-laki
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="jenis_kelamin" id="perempuan" value="perempuan" required>
                                    <label class="form-check-label" for="perempuan">
                                        Perempuan
                                    </label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="agama" class="form-label">Agama</label>
                                <select class="form-select" name="agama" id="agama" required>
                                    <option selected disabled>Pilih Agama</option>
                                    <option value="islam">Islam</option>
                                    <option value="kristen">Kristen</option>
                                    <option value="hindu">Hindu</option>
                                    <option value="budha">Budha</option>
                                    <option value="lainnya">Lainnya</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="sekolah_asal" class="form-label">Sekolah Asal</label>
                                <input type="text" class="form-control" name="sekolah_asal" id="sekolah_asal" placeholder="Nama sekolah asal" required />
                            </div>

                            <button type="submit" name="daftar" class="btn btn-primary btn-submit">Daftar</button>
                            <a href="index.php" class="btn btn-secondary btn-submit mt-2">Kembali</a>

                        </form>
                    </div>
                </div>
            </div>
        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>