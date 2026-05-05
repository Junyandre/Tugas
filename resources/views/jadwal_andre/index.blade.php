<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pelajaran - Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { background-color: #f4f7f6; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.05); }
        .table thead { background-color: #2c3e50; color: white; }
        .badge-time { background-color: #edf2f7; color: #2d3748; font-weight: 600; border: 1px solid #e2e8f0; }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold text-dark">Jadwal Pelajaran</h2>
            <p class="text-muted">Atur waktu pembelajaran Universitas Hang Tuah Pekanbaru</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                <i class="fas fa-home me-2"></i>Dashboard
            </a>
            <a href="{{ route('jadwal_andre.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Tambah Jadwal
            </a>
        </div>
    </div>

    <div class="card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="10%" class="text-center">Hari</th>
                        <th width="15%" class="text-center">Jam</th>
                        <th>Mata Pelajaran</th>
                        <th width="10%" class="text-center">Kelas</th>
                        <th>Guru Pengajar</th>
                        <th width="12%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwal as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-center"><span class="badge bg-info text-dark px-3">{{ $item->hari }}</span></td>
                        <td class="text-center small">
                            <span class="badge badge-time">{{ $item->jam_mulai }} - {{ $item->jam_selesai }}</span>
                        </td>
                        <td class="fw-semibold">{{ $item->pelajaran->nama_pelajaran ?? 'Mapel Tidak Ditemukan' }}</td>
                        <td class="text-center text-primary fw-bold">{{ $item->kelas->nama_kelas ?? '-' }}</td>
                        <td>{{ $item->guru->nama_guru ?? 'Belum Ada Guru' }}</td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="{{ route('jadwal_andre.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('jadwal_andre.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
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
                        <td colspan="7" class="text-center text-muted py-4">Belum ada jadwal yang diatur.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>