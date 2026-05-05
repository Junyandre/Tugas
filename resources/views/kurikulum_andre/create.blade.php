<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kurikulum - Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .form-label { font-weight: 600; color: #34495e; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold m-0 text-dark">Tambah Kurikulum Baru</h3>
                <a href="{{ route('kurikulum_andre.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card p-4">
                <form action="{{ route('kurikulum_andre.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Nama Kurikulum</label>
                        <input type="text" name="nama_kurikulum" class="form-control form-control-lg" placeholder="Contoh: Kurikulum Merdeka" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tahun Aktif</label>
                        <input type="text" name="tahun_aktif" class="form-control" placeholder="Contoh: 2025/2026" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Status Kurikulum</label>
                        <select name="status" class="form-select" required>
                            <option value="Aktif">Aktif</option>
                            <option value="Non-Aktif">Non-Aktif</option>
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg fw-bold">
                            <i class="fas fa-save me-2"></i>Simpan Kurikulum
                        </button>
                        <hr>
                        <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm text-muted text-center" style="text-decoration:none;">
                            <i class="fas fa-home me-1"></i> Ke Dashboard Utama
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>