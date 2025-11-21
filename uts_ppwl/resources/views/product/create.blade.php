@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">
    <h5>Tambah Produk</h5>
  </div>

  <div class="card-body">
    <form action="{{ route('products.store') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label>Kategori</label>
        <select name="category_id" class="form-select">
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->nama }}</option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control">
      </div>

      <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control">
      </div>

      <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control"></textarea>
      </div>

      <button class="btn btn-primary">Simpan</button>
      <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>
@endsection
