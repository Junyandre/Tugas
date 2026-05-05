<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Nilai - Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); border-top: 5px solid #ffc107; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold m-0 text-dark">Edit Nilai Siswa</h3>
                <a href="{{ route('nilai_andre.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-times me-1"></i> Batal
                </a>
            </div>

            <div class="card p-4">
                <form action="{{ route('nilai_andre.update', $nilai->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="text-center mb-4">
                        <span class="badge bg-warning text-dark p-2 px-3">Mode Perubahan Data</span>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Siswa</label>
                            <select name="siswa_id" class="form-select" required>
                                @foreach($siswa as $s)
                                    <option value="{{ $s->id }}" {{ $nilai->siswa_id == $s->id ? 'selected' : '' }}>
                                        {{ $s->nama_siswa }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Mata Pelajaran</label>
                            <select name="pelajaran_id" class="form-select" required>
                                @foreach($pelajaran as $p)
                                    <option value="{{ $p->id }}" {{ $nilai->pelajaran_id == $p->id ? 'selected' : '' }}>
                                        {{ $p->nama_pelajaran }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Semester</label>
                        <select name="semester" class="form-select" required>
                            <option value="Ganjil" {{ $nilai->semester == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="Genap" {{ $nilai->semester == 'Genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                    </div>

                    <hr>

                    <div class="row text-center">
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-primary fw-bold">Nilai Tugas</label>
                            <input type="number" name="nilai_tugas" value="{{ $nilai->nilai_tugas }}" class="form-control text-center" min="0" max="100" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-success fw-bold">Nilai UTS</label>
                            <input type="number" name="nilai_uts" value="{{ $nilai->nilai_uts }}" class="form-control text-center" min="0" max="100" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-danger fw-bold">Nilai UAS</label>
                            <input type="number" name="nilai_uas" value="{{ $nilai->nilai_uas }}" class="form-control text-center" min="0" max="100" required>
                        </div>
                    </div>

                    <div class="d-grid gap-2 mt-4">
                        <button type="submit" class="btn btn-success btn-lg fw-bold">
                            <i class="fas fa-sync-alt me-2"></i>Update Data Nilai
                        </button>
                        <hr>
                        <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm text-muted text-center" style="text-decoration:none;">
                            <i class="fas fa-home me-1"></i> Kembali ke Dashboard Utama
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>