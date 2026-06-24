<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk - Seller JUBEL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f4f6;
        }

        .hero {
            background: linear-gradient(135deg, #ff7a00, #f05a00, #ef4444);
            border-radius: 28px;
            padding: 32px;
            color: white;
            box-shadow: 0 18px 40px rgba(249, 115, 22, 0.35);
        }

        .form-card {
            background: white;
            border-radius: 28px;
            padding: 32px;
            box-shadow: 0 15px 35px rgba(0,0,0,.08);
            border: 1px solid #e5e7eb;
        }

        .input-style {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 14px;
            padding: 14px 16px;
            margin-top: 8px;
            outline: none;
            color: #111827;
            background: white;
        }

        .input-style:focus {
            border-color: #f97316;
            box-shadow: 0 0 0 3px rgba(249, 115, 22, .18);
        }

        .label-style {
            font-weight: 700;
            color: #111827;
        }

        .btn-orange {
            background: #ff6a00;
            color: white;
            font-weight: 800;
            border-radius: 14px;
            padding: 14px 24px;
            transition: .2s;
        }

        .btn-orange:hover {
            background: #ea580c;
            transform: translateY(-2px);
        }

        .btn-gray {
            background: #e5e7eb;
            color: #111827;
            font-weight: 800;
            border-radius: 14px;
            padding: 14px 24px;
            transition: .2s;
        }

        .btn-gray:hover {
            background: #d1d5db;
        }
    </style>
</head>

<body>

<x-customer-navbar />

<div class="max-w-5xl mx-auto px-4 py-8">

    <div class="hero mb-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

            <div>
                <h1 class="text-5xl font-extrabold drop-shadow">
                    Tambah Produk
                </h1>

                <p class="mt-3 text-white/90 text-lg">
                    Masukkan produk elektronik yang ingin kamu jual di JUBEL Electroshop.
                </p>
            </div>

            <a href="{{ route('seller.dashboard') }}"
               class="bg-white text-orange-600 px-6 py-4 rounded-2xl font-extrabold shadow-lg hover:bg-orange-50 transition">
                ← Dashboard Seller
            </a>

        </div>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-5 rounded-2xl mb-6 border border-red-200">
            <h3 class="font-extrabold mb-2">Ada data yang belum benar:</h3>

            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('seller.products.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="form-card space-y-6">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="label-style">Kode Produk</label>
                <input type="text"
                       name="code"
                       value="{{ old('code') }}"
                       placeholder="Contoh: PRD001"
                       class="input-style"
                       required>
            </div>

            <div>
                <label class="label-style">Nama Produk</label>
                <input type="text"
                       name="name"
                       value="{{ old('name') }}"
                       placeholder="Contoh: Laptop ASUS Vivobook"
                       class="input-style"
                       required>
            </div>

            <div>
                <label class="label-style">Kategori</label>
                <select name="category_id" class="input-style" required>
                    <option value="">Pilih Kategori</option>

                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="label-style">Brand</label>
                <select name="brand_id" class="input-style" required>
                    <option value="">Pilih Brand</option>

                    @foreach ($brands as $brand)
                        <option value="{{ $brand->id }}"
                            {{ old('brand_id') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="label-style">Harga</label>
                <input type="number"
                       name="price"
                       value="{{ old('price') }}"
                       placeholder="Contoh: 2500000"
                       class="input-style"
                       required>
            </div>

            <div>
                <label class="label-style">Stok</label>
                <input type="number"
                       name="stock"
                       value="{{ old('stock') }}"
                       placeholder="Contoh: 10"
                       class="input-style"
                       required>
            </div>

        </div>

        <div>
            <label class="label-style">Gambar Produk</label>
            <input type="file"
                   name="image"
                   class="input-style">
            <p class="text-sm text-gray-500 mt-2">
                Format gambar: JPG, JPEG, PNG. Maksimal 2MB.
            </p>
        </div>

        <div>
            <label class="label-style">Deskripsi Produk</label>
            <textarea name="description"
                      rows="5"
                      placeholder="Tulis deskripsi produk, kondisi, spesifikasi, dan garansi..."
                      class="input-style">{{ old('description') }}</textarea>
        </div>

        <div class="flex flex-col sm:flex-row gap-4 pt-4">

            <button type="submit" class="btn-orange">
                Simpan Produk
            </button>

            <a href="{{ route('seller.dashboard') }}"
               class="btn-gray text-center">
                Kembali
            </a>

        </div>

    </form>

</div>

</body>
</html>