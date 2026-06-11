<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  </head>
  <body>

    <nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm">
      <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('dashboard') }}">
    <img src="https://encrypted-tbn1.gstatic.com/images?q=tbn:ANd9GcROEi8iKfHCNb672CqJ4AP5w3LpRQ1O0EHjv1UwauWbZV9jOugc" alt="Logo LMS" height="40" class="d-inline-block align-text-top rounded shadow-sm">
</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="{{ route('dashboard') }}">Home</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Menu Akademik
              </a>
             <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="{{ route('dosen.index') }}">Dosen</a></li>
              <li><a class="dropdown-item" href="{{ route('mahasiswa.index') }}">Mahasiswa</a></li>
              <li><a class="dropdown-item" href="{{ route('jurusan.index') }}">Jurusan</a></li>
              <li><a class="dropdown-item" href="{{ route('matakuliah.index') }}">Mata Kuliah</a></li>
              <li><hr class="dropdown-divider"></li>
              <li><a class="dropdown-item fw-bold text-success" href="{{ route('kelas.index') }}"> Kelola Kelas</a></li>
            </ul>
            </li>
          </ul>
          <form class="d-flex" role="search">
            <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search"/>
            <button class="btn btn-outline-success" type="submit">Search</button>
          </form>
        </div>
      </div>
    </nav>
    <div class="container mt-5">
        <div class="p-5 mb-4 bg-light rounded-3 shadow-sm">
            <div class="container-fluid py-5">
                <h1 class="display-5 fw-bold">Selamat Datang di Portal Akademik</h1>
                <p class="col-md-8 fs-4">Sistem informasi pengelolaan data Mahasiswa, Dosen, Mata Kuliah, dan Penjadwalan Kelas secara Real-Time.</p>
                <a href="{{ action([App\Http\Controllers\KelasController::class, 'index']) }}" class="btn btn-primary btn-lg">Lihat Jadwal Kelas</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>