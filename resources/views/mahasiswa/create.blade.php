<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
  </head>
  <body>
    @if ($errors->any())
      <div class="alert alert-danger">
          <ul>
              @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
              @endforeach
          </ul>
      </div>
    @endif
    <div class="container mt-5">
      <h1 class="text-center mb-5">Form Tambah Data Mahasiswa</h1>
      <a href="{{ route('mahasiswa.index') }}" class="btn btn-primary mb-3">Data Mahasiswa</a>
      <div class="card">
        <div class="card-body">
          <form enctype="multipart/form-data" action="{{ route('mahasiswa.store') }}" method="POST">
            @csrf
            <div class="mb-3">
              <label for="nim" class="form-label">NIM</label>
              <input type="text" class="form-control" id="nim" name="nim">
            </div> <div class="mb-3">
              <label for="nama" class="form-label">NAMA</label>
              <input type="text" class="form-control" id="nama" name="nama">
            </div>
            <div class="mb-3">
              <label for="jurusan" class="form-label">JURUSAN</label>
              <input type="text" class="form-control" id="jurusan" name="jurusan">
            </div>
            <div class="mb-3">
              <label for="gambar" class="form-label">GAMBAR</label>
              <input type="file" class="form-control" value="{{ old('gambar') }}" id="gambar" name="gambar" accept="image/*" onchange="document.getElementById('output').src = window.URL.createObjectURL(this.files[0])">
            </div>
            <div class="mt-3">
              <img src="" id="output" width="500" alt="">
            </div>
            <button type="submit" class="btn btn-primary float-end">Submit</button>
          </form>
        </div>
      </div>
    </div>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
  </body>
</html>