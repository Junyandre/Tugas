<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kelas - Akademik</title>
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
        <div class="col-md-7">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold m-0 text-dark">Edit Data Kelas</h3>
                <a href="{{ route('kelas_andre.index') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fas fa-times me-1"></i> Batal
                </a>
            </div>

            <div class="card p-4">
                <form action="{{ route('kelas_andre.update', $kelas->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="text-center mb-4">
                        <span class="badge bg-warning text-dark p-2 px-3">Mode Perubahan Data</span>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-8">
                            <label class="form-label fw-bold">Nama Kelas</label>
                            <input type="text" name="nama_kelas" value="{{ $kelas->nama_kelas }}" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold">Tingkat</label>
                            <select name="tingkat" class="form-select" required>
                                @foreach(['10', '11', '12'] as $t)
                                    <option value="{{ $t }}" {{ $kelas->tingkat == $t ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">Jurusan</label>
                        <select name="jurusan_id" class="form-select" required>
                            @foreach($jurusan as $j)
                                <option value="{{ $j->id }}" {{ $kelas->jurusan_id == $j->id ? 'selected' : '' }}>
                                    {{ $j->nama_jurusan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold">Wali Kelas</label>
                        <select name="guru_id" class="form-select" required>
                            @foreach($guru as $g)
                                <option value="{{ $g->id }}" {{ $kelas->guru_id == $g->id ? 'selected' : '' }}>
                                    {{ $g->nama_guru }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg fw-bold">
                            <i class="fas fa-sync-alt me-2"></i>Update Data Kelas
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