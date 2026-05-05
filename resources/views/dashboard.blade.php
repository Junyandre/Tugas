<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Informasi Akademik</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome untuk Icon -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .main-title {
            color: #2c3e50;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .univ-name {
            color: #7f8c8d;
            font-size: 1.1rem;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .profile-section {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
        }
        .module-card h3 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }
        .module-card h3 i {
            margin-right: 10px;
        }
        .list-group-item {
            border: none;
            padding: 12px 20px;
            transition: all 0.2s;
            background-color: transparent;
        }
        .list-group-item:hover {
            background-color: #edf2f7;
            padding-left: 25px;
        }
        .list-group-item a {
            text-decoration: none;
            color: #4a5568;
            font-weight: 500;
            display: block;
        }
        footer {
            margin-top: 50px;
            color: #95a5a6;
            font-size: 0.9rem;
        }
        .badge-prodi {
            background-color: rgba(255,255,255,0.2);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <!-- Header -->
    <div class="text-center mb-5">
        <h1 class="main-title mb-1">SISTEM INFORMASI AKADEMIK</h1>
        <p class="univ-name">Universitas Hang Tuah Pekanbaru</p>
        <div class="mx-auto" style="width: 80px; height: 4px; background-color: #3498db; border-radius: 2px;"></div>
    </div>

    <div class="row g-4 justify-content-center">
        <!-- Profil Card -->
        <div class="col-lg-10">
            <div class="card profile-section p-4">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <i class="fas fa-user-circle fa-4x text-light"></i>
                    </div>
                    <div class="ms-4">
                        <h4 class="mb-1">Selamat Datang, <strong>M. Junyandre</strong></h4>
                        <span class="badge-prodi"><i class="fas fa-graduation-cap me-2"></i>Teknik Informatika</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Master Data -->
        <div class="col-lg-5 col-md-6">
            <div class="card h-100 p-4 module-card">
                <h3 style="color: #2196F3;">
                    <i class="fas fa-database"></i> Master Data
                </h3>
                <p class="text-muted small">Konfigurasi data dasar sistem:</p>
                <div class="list-group list-group-flush">
                    <div class="list-group-item">
                        <a href="{{ route('siswa.index') }}"><i class="fas fa-users me-2 text-primary"></i> Manajemen Siswa</a>
                    </div>
                    <div class="list-group-item">
                        <a href="{{ route('guru.index') }}"><i class="fas fa-chalkboard-teacher me-2 text-primary"></i> Manajemen Guru</a>
                    </div>
                    <div class="list-group-item">
                        <a href="{{ route('pelajaran.index') }}"><i class="fas fa-book me-2 text-primary"></i> Mata Pelajaran</a>
                    </div>
                    <div class="list-group-item">
                        <a href="{{ route('jurusan.index') }}"><i class="fas fa-folder-open me-2 text-primary"></i> Daftar Jurusan</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modul Akademik -->
        <div class="col-lg-5 col-md-6">
            <div class="card h-100 p-4 module-card">
                <h3 style="color: #4CAF50;">
                    <i class="fas fa-graduation-cap"></i> Modul Akademik
                </h3>
                <p class="text-muted small">Kelola proses pendidikan aktif:</p>
                <div class="list-group list-group-flush">
                    <div class="list-group-item">
                        <a href="{{ route('kurikulum_andre.index') }}"><i class="fas fa-stream me-2 text-success"></i> Data Kurikulum</a>
                    </div>
                    <div class="list-group-item">
                        <a href="{{ route('kelas_andre.index') }}"><i class="fas fa-door-open me-2 text-success"></i> Manajemen Kelas</a>
                    </div>
                    <div class="list-group-item">
                        <a href="{{ route('jadwal_andre.index') }}"><i class="fas fa-calendar-alt me-2 text-success"></i> Jadwal Pelajaran</a>
                    </div>
                    <div class="list-group-item">
                        <a href="{{ route('nilai_andre.index') }}"><i class="fas fa-file-invoice me-2 text-success"></i> Input Nilai Siswa</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center">
        <hr class="w-75 mx-auto mb-4">
        <p>&copy; 2026 - <span class="fw-bold text-dark">Tugas UTS Laravel Junyandre</span></p>
        <p class="small">Fakultas Ilmu Komputer - Universitas Hang Tuah Pekanbaru</p>
    </footer>
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>