@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between">
    <h5>Daftar Produk</h5>
    <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">Tambah Produk</a>
  </div>

  <div class="card-body">
    <form method="GET" class="mb-3">
      <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Cari produk..." value="{{ $q ?? '' }}">
        <button class="btn btn-outline-secondary">Search</button>
      </div>
    </form>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-hover">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama Produk</th>
          <th>Kategori</th>
          <th>Harga</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      @foreach($products as $i => $p)
        <tr>
          <td>{{ $products->firstItem() + $i }}</td>
          <td>{{ $p->nama_produk }}</td>
          <td>{{ $p->category->nama }}</td>
          <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
          <td>
            <a href="{{ route('products.edit', $p) }}" class="btn btn-warning btn-sm">Edit</a>

            <form method="POST" action="{{ route('products.destroy', $p) }}" class="d-inline delete-form">
              @csrf
              @method('DELETE')
              <button type="button" class="btn btn-danger btn-sm btn-delete">Hapus</button>
            </form>
          </td>
        </tr>
      @endforeach
      </tbody>
    </table>

    {{ $products->links() }}
  </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.btn-delete').forEach(btn => {
  btn.addEventListener('click', function() {
    const form = this.closest(".delete-form");
    Swal.fire({
      title: "Hapus produk?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonText: "Ya",
      cancelButtonText: "Batal"
    }).then((result) => {
      if (result.isConfirmed) form.submit();
    });
  });
});
</script>
@endpush
