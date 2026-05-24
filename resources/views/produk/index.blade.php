<!DOCTYPE html>
<html>
<head>
    <title>Belajar CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container" style="padding: 1.5rem 0;">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 m-0">Data Produk</h1>
        <a href="/produk/create" class="btn btn-primary btn-sm">
            Tambah Produk
        </a>
    </div>

    <table class="table table-bordered table-hover">
        <thead class="table-secondary">
            <tr>
                <th>Nama</th>
                <th>Harga</th>
                <th width="160">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($produk as $p)
            <tr>
                <td>{{ $p->nama }}</td>
                <td>Rp {{ number_format($p->harga) }}</td>
                <td>
                    <a href="/produk/edit/{{ $p->id }}" class="btn btn-warning btn-sm">Edit</a>
                    <a href="#"class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $p->id }}"> Detail </a>
                    <a href="/produk/delete/{{ $p->id }}" class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin mau hapus?')">Hapus</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center text-muted">
                    Belum ada data produk.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<div class="modal fade" id="modalDetail{{ $p->id }}" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Detail Produk</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p><strong>Nama:</strong> {{ $p->nama }}</p>
        <p><strong>Harga:</strong> Rp {{ number_format($p->harga) }}</p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>

    </div>
  </div>
</div>

</body>
</html>