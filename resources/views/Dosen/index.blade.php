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
            <th>Nama Lengkap</th>
            <th>NIP</th>
            <th>NIDN</th>
            <th>Pendidikan_Terakhir</th>
            <th>Jurusan</th>
            <th>Tempat Lahir</th>
            <th>Tanggal Lahir</th>
            <th>Alamat</th>
            <th>Tanggal Dibuat</th>
            <th>Aksi</th>
        </thead>
        @foreach ($dosen as $d)
        <tr>
            <td>{{$d->id}}</td>
            <td>{{$d->fullname}}</td>
            <td>{{$d->nip}}</td>
            <td>{{$d->nidn}}</td>
            <td>{{$d->pendidikan_terakhir}}</td>
            <td>{{$d->jurusan_id}}</td>
            <td>{{$d->tempat_lahir}}</td>
            <td>{{$d->tanggal_lahir}}</td>
            <td>{{$d->alamat}}</td>
            <td>{{$d->created_at}}</td>
            <td>
                <a href={{route('dosen.edit', $d->id)}}>
                    <input type="button" value="Edit">
                </a>
                <form action="{{route('dosen.delete', $d->id)}}"  method="post">
                    @csrf
                    <input type="hidden" name="id" value="{{$d->id}}">
                    <input type="hidden" name="_method" value="DELETE">
                    <input type="submit" value="Delete">
                </form>
            </td>
        </tr>
        @endforeach
    </table>
        <a href={{route('dosen.add')}}>
        <input type="button" value="Create">
    </a>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>