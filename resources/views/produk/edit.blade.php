<!DOCTYPE html>
<html>
<head>
    <title>CRUD Produk</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body></body>
<h1 class="mb-4">Edit Produk</h1>

<div class="card p-4">
    <form action="/produk/update/{{ $produk->id }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nama Produk</label>
            <input type="text" name="nama" class="form-control" value="{{ $produk->nama }}" required>
        </div>

        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ $produk->harga }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="/produk" class="btn btn-secondary">Kembali</a>
    </form>
</div>
</body>
</html>