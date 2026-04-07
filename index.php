<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Pendaftaran Siswa Baru | SMK Coding</title>
        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            :root {
                --primary-color: #003366;
                --secondary-color: #0066cc;
            }
            
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            header {
                background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
                color: white;
                padding: 3rem 0;
                text-align: center;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            }

            header h1 {
                font-size: 3rem;
                font-weight: 700;
                margin-bottom: 0.5rem;
            }

            header h3 {
                font-size: 1.2rem;
                font-weight: 300;
                letter-spacing: 1px;
            }

            .menu-section {
                margin: 3rem 0;
            }

            .menu-section h4 {
                font-size: 1.5rem;
                font-weight: 600;
                color: var(--primary-color);
                margin-bottom: 2rem;
                text-transform: uppercase;
            }

            .card-menu {
                transition: transform 0.3s ease, box-shadow 0.3s ease;
                border: none;
                border-radius: 10px;
                box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            }

            .card-menu:hover {
                transform: translateY(-5px);
                box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            }

            .card-menu .card-body {
                padding: 2rem;
                text-align: center;
            }

            .card-menu i {
                font-size: 2.5rem;
                color: var(--secondary-color);
                margin-bottom: 1rem;
            }

            .btn-custom {
                padding: 0.75rem 2rem;
                font-weight: 600;
                border-radius: 8px;
                transition: all 0.3s ease;
            }

            .btn-primary-custom {
                background-color: var(--secondary-color);
                border-color: var(--secondary-color);
            }

            .btn-primary-custom:hover {
                background-color: var(--primary-color);
                border-color: var(--primary-color);
                transform: scale(1.05);
            }

            footer {
                background-color: var(--primary-color);
                color: white;
                padding: 2rem 0;
                margin-top: 4rem;
                text-align: center;
            }

            .container-section {
                padding: 2rem 0;
            }
        </style>
    </head>
    <body>
        <!-- Navigation Bar -->
        <nav class="navbar navbar-expand-lg navbar-dark" style="background-color: var(--primary-color);">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="index.php">
                    <i class="fas fa-school me-2"></i>SMK Coding
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item">
                            <a class="nav-link active" href="profilsekolah.html">Profil Sekolah</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="jurusan.html">Jurusan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="kontak.html">Kontak</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Header Section -->
        <header>
            <h3>PENDAFTARAN SISWA BARU</h3>
            <h1>SMK CODING</h1>
        </header>

        <!-- Main Content -->
        <div class="container container-section">
            <div class="menu-section">
                <h4><i class="fas fa-bars me-2"></i>Menu Utama</h4>
                
                <div class="row g-4">
                    <!-- Card Daftar Baru -->
                    <div class="col-md-6 col-lg-5">
                        <div class="card card-menu">
                            <div class="card-body">
                                <i class="fas fa-user-plus"></i>
                                <h5 class="card-title mt-3">Daftar Siswa Baru</h5>
                                <p class="card-text text-muted">Daftarkan diri Anda sebagai siswa baru di SMK Coding</p>
                                <a href="form-daftar.php" class="btn btn-primary btn-custom btn-primary-custom">
                                    <i class="fas fa-arrow-right me-2"></i>Mulai Daftar
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Card Lihat Siswa -->
                    <div class="col-md-6 col-lg-5">
                        <div class="card card-menu">
                            <div class="card-body">
                                <i class="fas fa-list"></i>
                                <h5 class="card-title mt-3">Lihat Data Siswa</h5>
                                <p class="card-text text-muted">Lihat daftar siswa yang telah terdaftar di SMK Coding</p>
                                <a href="list-siswa.php" class="btn btn-success btn-custom" style="background-color: #28a745;">
                                    <i class="fas fa-eye me-2"></i>Lihat Siswa
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer>
            <div class="container">
                <p class="mb-0">&copy; 2026 SMK Coding. Semua Hak Dilindungi.</p>
                <small class="text-secondary">Sistem Pendaftaran Siswa Baru</small>
            </div>
        </footer>

        <!-- Bootstrap 5 JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>