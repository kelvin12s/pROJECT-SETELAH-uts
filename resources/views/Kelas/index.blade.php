<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Kelas</title>
    <link class="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Daftar Kelas Kuliah</h4>
            <a href="{{ action([App\Http\Controllers\KelasController::class, 'create']) }}" class="btn btn-primary btn-sm">Tambah Kelas Baru</a>
        </div>
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Kelas</th>
                            <th>Nama Dosen</th>
                            <th>Nama Mata Kuliah</th>
                            <th>Ruang Kelas</th>
                            <th>Hari</th>
                            <th>Jam</th>
                            <th>Tahun Ajaran</th>
                            <th class="text-center" style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data_kelas as $kelas)
                            <tr>
                                <td>{{ $kelas->kode_kelas }}</td>
                                <td>{{ $kelas->dosen->nama_dosen ?? 'Tidak Ada Data' }}</td>
                                <td>{{ $kelas->mataKuliah->nama_mk ?? 'Tidak Ada Data' }}</td>
                                <td>{{ $kelas->ruang_kelas }}</td>
                                <td>{{ ucfirst($kelas->hari) }}</td>
                                <td>{{ $kelas->jam }}</td>
                                <td>{{ $kelas->tahun_ajaran }}</td>
                                <td class="text-center">
                                    <form action="{{ action([App\Http\Controllers\KelasController::class, 'destroy'], $kelas->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kelas ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus Kelas</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center text-muted">Belum ada data kelas yang didaftarkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>