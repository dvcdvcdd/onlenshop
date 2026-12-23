@extends('layouts.admin')
@section('page-title', 'Index Produk')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="">
        <h3>Produk</h3>
        <p class="text-muted">Kelola Toko Onlen</p>
    </div>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        Tambah Produk
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>no</th>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>{{$loop->index+1 }}</td>
                    <td>
                        @if ($product->image)
                        <img src="{{ asset('storage/' .$product->image) }}"
                        width="55" height="55"
                        class="rounded object-fit.cover">
                        @else
                        <span class="text-muted">No Image</span>

                        @endif
                    </td>

                    <td>{{ $product->name }}</td>
                    <td></td>
                    <td>
                    Rp {{ number_format($product->price, 0, ',',',') }}
                    </td>

                    <td>{{ $product->stock }}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.products.show', $product) }}"
                            class="btn btn-sm btn-info">Detail</a>

                            <a href="{{ route('admin.products.edit', $product) }}"
                            class="btn btn-sm btn-info">Edit</a>

                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                            onsubmit="return confirm('hapus produk ini?')">
                        @csrf
                    @method('DELETE')
                <button class="btn btn-sm btn-danger">Hapus</button>
                </form>

                        </div>
                    </td>

                </tr>
                @empty
                <tr>
                    <td class="text-center py-4" colspan="7">
                        Belum ada produk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
