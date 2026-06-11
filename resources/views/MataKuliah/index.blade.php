<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
    <table class="table table-striped">
        <thead>
            <th>No</th>
            <th>Jurusan Id</th>
            <th>Kode Mata Kuliah</th>
            <th>Nama Mata Kuliah</th>
            <th>SKS</th>
            <th>Dosen Id</th>
            <th>Tanggal Dibuat</th>
            <th>Aksi</th>
        </thead>
        @foreach ($matakuliah as $mk)
        <tr>
            <td>{{$mk->id}}</td>
            <td>{{$mk->jurusan_id}}</td>
            <td>{{$mk->kode_mata_kuliah}}</td>
            <td>{{$mk->nama_mata_kuliah}}</td>
            <td>{{$mk->sks}}</td>
            <td>{{$mk->dosen_id}}</td>
            <td>{{$mk->created_at}}</td>
            <td>
                <a href={{route('matakuliah.edit', $mk->id)}}>
                    <input type="button" value="Edit">
                </a>
                <form action="{{route('matakuliah.delete', $mk->id)}}"  method="post">
                    @csrf
                    <input type="hidden" name="id" value="{{$mk->id}}">
                    <input type="hidden" name="_method" value="DELETE">
                    <input type="submit" value="Delete">
                </form>
            </td>
        </tr>
        @endforeach
    </table>
        <a href={{route('matakuliah.add')}}>
        <input type="button" value="Create">
    </a>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>