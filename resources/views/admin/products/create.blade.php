@extends("layouts.admin")
    @section('title', 'Tambah Produk')

    @section('content')

    <h3 class="mb4">Tambah Produk</h3>
    <div class="card shadow-s">
        <div class="card-body">
            <form action="{{ route('admin.products.store') }}" method="post"
            enctype="multipart/form-data">
        @csrf
    <div class="mb-3">
        <label for="" class="form-label">Nama Produk</label>
        <input type="text" name="name"
        class="form-control @error('name') is-invalid @enderror"
        value="{{ old('name') }}">
        @error('name')
        <div class="invalid-feedback">{{ $message }}</div>


        @enderror
    </div>

<div class="mb-3">
    <label for="" class="form-label">Harga</label>
    <input type="number" name="price"
    class="form-control"
    value="{{ old('price') }}">
</div>


    <div class="mb-3">
        <label for="" class="form-label">Stock</label>
        <input type="number" name="stock" id=""
    class="form-control"
    value="{{ old('stock') }}">
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Deskripsi</label>
        <textarea name="description" rows="4"
        class="form-control">{{ old('description') }}</textarea>
    </div>

    <div class="mb-3">
        <label for="" class="form-label">Gambar Produk</label>
        <input type="file" name="image" class="form-control">
    </div>

    <button class="btn btn-primary" type="submit">Simpan Produk</button>

    <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
        Kembali
    </a>


</form>
        </div>
    </div>



    @endsection
    <!-- Order your soul. Reduce your wants. - Augustine -->
