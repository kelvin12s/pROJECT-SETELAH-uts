<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Kelas Baru</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5" style="max-width: 700px;">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Form Tambah Kelas</h4>
        </div>
        <div class="card-body">
            
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ action([App\Http\Controllers\KelasController::class, 'store']) }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-bold">Kode Kelas</label>
                    <input type="text" name="kode_kelas" class="form-control" value="{{ old('kode_kelas') }}" placeholder="Contoh: IF-A" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Mata Kuliah</label>
                    <select name="kode_mata_kuliah" class="form-select" required>
                        <option value="">-- Pilih Mata Kuliah --</option>
                        @foreach($mata_kuliah as $mk)
                            <option value="{{ $mk->id }}" {{ old('kode_mata_kuliah') == $mk->id ? 'selected' : '' }}>
                                {{ $mk->nama_mk }} </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Dosen Pengajar</label>
                    <select name="kode_dosen" class="form-select" required>
                        <option value="">-- Pilih Dosen --</option>
                        @foreach($dosen as $dsn)
                            <option value="{{ $dsn->id }}" {{ old('kode_dosen') == $dsn->id ? 'selected' : '' }}>
                                {{ $dsn->nama_dosen }} </option>
                        @endforeach
                    </select>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Hari</label>
                        <select name="hari" class="form-select" required>
                            <option value="">-- Pilih Hari --</option>
                            @foreach($hari as $h)
                                <option value="{{ $h }}" {{ old('hari') == $h ? 'selected' : '' }}>{{ ucfirst($h) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Jam Kuliah</label>
                        <select name="jam" class="form-select" required>
                            <option value="">-- Pilih Jam --</option>
                            @foreach($jam as $j)
                                <option value="{{ $j }}" {{ old('jam') == $j ? 'selected' : '' }}>{{ $j }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Tahun Ajaran</label>
                        <input type="text" name="tahun_ajaran" class="form-control" value="{{ old('tahun_ajaran') }}" placeholder="Contoh: 2025/2026" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Ruang Kelas</label>
                        <input type="text" name="ruang_kelas" class="form-control" value="{{ old('ruang_kelas') }}" placeholder="Contoh: Lab Komputer 1" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold">Jumlah Max Mahasiswa</label>
                    <input type="number" name="jumlah_max" class="form-control" value="{{ old('jumlah_max') }}" min="1" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold d-block">Semester</label>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="semester" id="ganjil" value="ganjil" {{ old('semester', 'ganjil') == 'ganjil' ? 'checked' : '' }}>
                        <label class="form-check-label" for="ganjil">Ganjil</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="semester" id="genap" value="genap" {{ old('semester') == 'genap' ? 'checked' : '' }}>
                        <label class="form-check-label" for="genap">Genap</label>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ action([App\Http\Controllers\KelasController::class, 'index']) }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-success">Simpan Kelas</button>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>