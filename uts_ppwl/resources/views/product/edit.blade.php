@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header">
    <h5>Edit Produk</h5>
  </div>

  <div class="card-body">
    <form action="{{ route('products.update', $product) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label>Kategori</label>
        <select name="category_id" class="form-select">
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}" 
              {{ $product->category_id == $cat->id ? 'selected' : '' }}>
              {{ $cat->nama }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="mb-3">
        <label>Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control" value="{{ $product->nama_produk }}">
      </div>

      <div class="mb-3">
        <label>Harga</label>
        <input type="number" name="harga" class="form-control" value="{{ $product->harga }}">
      </div>

      <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control">{{ $product->deskripsi }}</textarea>
      </div>

      <button class="btn btn-primary">Update</button>
      <a href="{{ route('products.index') }}" class="btn btn-secondary">Batal</a>
    </form>
  </div>
</div>
@endsection
