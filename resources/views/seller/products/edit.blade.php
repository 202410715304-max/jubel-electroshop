<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk - JUBEL</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<x-customer-navbar />

<div class="max-w-4xl mx-auto px-4 py-8">

    <div class="bg-gradient-to-r from-orange-500 to-red-500 rounded-3xl p-8 text-white shadow-xl mb-8">
        <h1 class="text-4xl font-extrabold">Edit Produk</h1>
        <p class="mt-2">Perbarui data produk yang kamu jual.</p>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('seller.products.update', $product->id) }}" method="POST" enctype="multipart/form-data"
          class="bg-white rounded-3xl shadow p-8 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="font-bold">Kode Produk</label>
            <input type="text" name="code" value="{{ old('code', $product->code) }}"
                   class="w-full border rounded-xl p-3 mt-2" required>
        </div>

        <div>
            <label class="font-bold">Nama Produk</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}"
                   class="w-full border rounded-xl p-3 mt-2" required>
        </div>

        <div>
            <label class="font-bold">Kategori</label>
            <select name="category_id" class="w-full border rounded-xl p-3 mt-2" required>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="font-bold">Brand</label>
            <select name="brand_id" class="w-full border rounded-xl p-3 mt-2" required>
                @foreach ($brands as $brand)
                    <option value="{{ $brand->id }}" {{ $product->brand_id == $brand->id ? 'selected' : '' }}>
                        {{ $brand->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="font-bold">Harga</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}"
                   class="w-full border rounded-xl p-3 mt-2" required>
        </div>

        <div>
            <label class="font-bold">Stok</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}"
                   class="w-full border rounded-xl p-3 mt-2" required>
        </div>

        <div>
            <label class="font-bold">Gambar Produk</label>

            @if($product->image)
                <img src="{{ asset('storage/'.$product->image) }}"
                     class="w-40 h-40 object-cover rounded-xl my-3">
            @endif

            <input type="file" name="image" class="w-full border rounded-xl p-3 mt-2">
        </div>

        <div>
            <label class="font-bold">Deskripsi</label>
            <textarea name="description" rows="4"
                      class="w-full border rounded-xl p-3 mt-2">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                    class="bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-xl font-bold">
                Simpan Perubahan
            </button>

            <a href="{{ route('seller.dashboard') }}"
               class="bg-gray-200 hover:bg-gray-300 px-6 py-3 rounded-xl font-bold">
                Kembali
            </a>
        </div>
    </form>

</div>

</body>
</html>