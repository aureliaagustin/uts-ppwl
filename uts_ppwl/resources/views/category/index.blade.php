@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">Daftar Kategori</h5>
    <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">+ Tambah Kategori</a>
  </div>

  <div class="card-body">

    {{-- FORM SEARCH --}}
    <form method="GET" class="mb-3">
      <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Cari kategori..."
               value="{{ $q ?? '' }}">
        <button class="btn btn-outline-secondary" type="submit">Search</button>
      </div>
    </form>

    {{-- FLASH MESSAGE --}}
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- TABEL KATEGORI --}}
    <table class="table table-striped">
      <thead>
        <tr>
          <th style="width: 60px;">#</th>
          <th>Nama Kategori</th>
          <th style="width: 160px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($categories as $index => $category)
        <tr>
          <td>{{ $categories->firstItem() + $index }}</td>
          <td>{{ $category->nama }}</td>
          <td>
            <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('categories.destroy', $category->id) }}"
                  method="POST"
                  class="d-inline delete-form">
              @csrf
              @method('DELETE')
              <button type="button" class="btn btn-danger btn-sm btn-delete">
                Hapus
              </button>
            </form>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="3" class="text-center">Belum ada kategori.</td>
        </tr>
        @endforelse
      </tbody>
    </table>

    {{-- PAGINATION --}}
    {{ $categories->links() }}

  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.querySelectorAll('.btn-delete').forEach(function (button) {
      button.addEventListener('click', function () {
          const form = this.closest('.delete-form');
          Swal.fire({
              title: 'Yakin ingin menghapus?',
              text: "Data kategori akan dihapus permanen.",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#d33',
              cancelButtonColor: '#3085d6',
              confirmButtonText: 'Ya, hapus',
              cancelButtonText: 'Batal'
          }).then((result) => {
              if (result.isConfirmed) {
                  form.submit();
              }
          });
      });
  });
</script>
@endpush
