<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekap Nilai Siswa - Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .table thead { background-color: #2c3e50; color: white; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Rekap Nilai Siswa</h2>
            <p class="text-muted">Hasil evaluasi akademik Universitas Hang Tuah Pekanbaru</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-home me-2"></i>Dashboard
            </a>
            <a href="{{ route('nilai_andre.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Input Nilai Baru
            </a>
        </div>
    </div>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th class="text-start">Nama Siswa</th>
                        <th class="text-start">Mata Pelajaran</th>
                        <th>Semester</th>
                        <th>Tugas</th>
                        <th>UTS</th>
                        <th>UAS</th>
                        <th class="table-primary text-dark">Nilai Akhir</th> <!-- Kolom Baru -->
                        <th width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($nilai as $item)
                    @php
                        // Logika perhitungan Nilai Akhir (30%, 30%, 40%)
                        $nilai_akhir = ($item->nilai_tugas * 0.3) + ($item->nilai_uts * 0.3) + ($item->nilai_uas * 0.4);
                    @endphp
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td class="text-start fw-bold">{{ $item->siswa->nama_siswa ?? 'Siswa Tidak Dikenal' }}</td>
                        <td class="text-start">{{ $item->pelajaran->nama_pelajaran ?? '-' }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $item->semester }}</span></td>
                        <td>{{ $item->nilai_tugas }}</td>
                        <td>{{ $item->nilai_uts }}</td>
                        <td>{{ $item->nilai_uas }}</td>
                        <td class="fw-bold text-primary">
                            <!-- Menampilkan hasil perhitungan -->
                            {{ number_format($nilai_akhir, 2) }}
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('nilai_andre.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit text-white"></i>
                                </a>
                                <form action="{{ route('nilai_andre.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data nilai ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Belum ada data nilai.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>