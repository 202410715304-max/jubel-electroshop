<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Seller - JUBEL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #f3f4f6;
            color: #111827;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 32px 16px;
        }

        .hero {
            background: linear-gradient(135deg, #ff7a00, #f05a00, #ef4444);
            border-radius: 28px;
            padding: 34px;
            color: white;
            box-shadow: 0 18px 40px rgba(249,115,22,.35);
            margin-bottom: 32px;
        }

        .hero-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            flex-wrap: wrap;
        }

        .hero h1 {
            margin: 0;
            font-size: 42px;
            font-weight: 800;
        }

        .hero p {
            margin-top: 10px;
            font-size: 18px;
            color: rgba(255,255,255,.9);
        }

        .hero-actions {
            display: flex;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn-add {
            background: white;
            color: #ea580c;
            padding: 15px 24px;
            border-radius: 18px;
            font-weight: 800;
            box-shadow: 0 12px 25px rgba(0,0,0,.15);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .stat-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 36px;
        }

        .card {
            background: white;
            border-radius: 24px;
            padding: 26px;
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
            border: 1px solid #e5e7eb;
            text-decoration: none;
            display: block;
        }

        .card-title {
            color: #6b7280;
            font-size: 18px;
            margin: 0;
        }

        .card-number {
            font-size: 42px;
            font-weight: 800;
            margin: 8px 0 0;
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 22px;
            gap: 16px;
        }

        .section-head h2 {
            margin: 0;
            font-size: 36px;
            font-weight: 800;
        }

        .product-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 24px;
        }

        .product-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
            border: 1px solid #e5e7eb;
            min-height: 100%;
        }

        .product-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            display: block;
            background: #e5e7eb;
        }

        .product-body {
            padding: 22px;
        }

        .product-name {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
        }

        .product-price {
            margin: 10px 0 0;
            color: #ea580c;
            font-size: 26px;
            font-weight: 800;
        }

        .product-stock {
            margin: 6px 0 0;
            color: #6b7280;
            font-size: 16px;
        }

        .product-actions {
            display: flex;
            gap: 10px;
            margin-top: 18px;
        }

        .btn-edit,
        .btn-delete {
            flex: 1;
            border: none;
            border-radius: 14px;
            padding: 13px 10px;
            font-weight: 800;
            font-size: 15px;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            color: white;
        }

        .btn-edit {
            background: #2563eb;
        }

        .btn-delete {
            background: #dc2626;
            width: 100%;
        }

        .empty {
            grid-column: 1 / -1;
            background: white;
            border-radius: 24px;
            padding: 48px 24px;
            text-align: center;
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
        }

        @media (max-width: 1000px) {
            .product-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .stat-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 640px) {
            .product-grid {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 32px;
            }

            .section-head {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>

<x-customer-navbar />

<div class="container">

    <div class="hero">
        <div class="hero-row">
            <div>
                <h1>Dashboard Seller</h1>
                <p>Kelola produk dan pesanan tokomu di JUBEL Electroshop.</p>
            </div>

            <div class="hero-actions">
                <a href="{{ route('seller.products.create') }}" class="btn-add">
                    ➕ Tambah Produk
                </a>

                <a href="{{ route('seller.orders.index') }}" class="btn-add">
                    🧾 Pesanan Masuk
                </a>
            </div>
        </div>
    </div>

    <div class="stat-grid">
        <div class="card">
            <p class="card-title">Produk Saya</p>
            <h2 class="card-number" style="color:#ea580c;">
                {{ $totalProducts }}
            </h2>
        </div>

        <a href="{{ route('seller.orders.index') }}" class="card">
            <p class="card-title">Pesanan Masuk</p>
            <h2 class="card-number" style="color:#2563eb;">
                {{ $sellerOrderCount ?? 0 }}
            </h2>
            <p style="color:#ea580c; font-weight:800; margin-top:10px;">Lihat Pesanan →</p>
        </a>

        <div class="card">
            <p class="card-title">Status Seller</p>
            <h2 style="color:#16a34a; font-size:34px; font-weight:800; margin:10px 0 0;">
                Terverifikasi
            </h2>
        </div>
    </div>

    <div class="section-head">
        <h2>Produk Saya</h2>
        <span style="color:#6b7280; font-size:18px;">
            Total {{ $totalProducts }} Produk
        </span>
    </div>

    <div class="product-grid">

        @forelse($myProducts as $product)

            <div class="product-card">

                @if($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}"
                         class="product-img"
                         alt="{{ $product->name }}">
                @else
                    <div class="product-img" style="display:flex; align-items:center; justify-content:center; color:#6b7280;">
                        Tidak ada gambar
                    </div>
                @endif

                <div class="product-body">
                    <h3 class="product-name">
                        {{ $product->name }}
                    </h3>

                    <p class="product-price">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    <p class="product-stock">
                        Stok: {{ $product->stock }}
                    </p>

                    <div class="product-actions">
                        <a href="{{ route('seller.products.edit', $product->id) }}"
                           class="btn-edit">
                            ✏ Edit
                        </a>

                        <form action="{{ route('seller.products.destroy', $product->id) }}"
                              method="POST"
                              style="flex:1; margin:0;"
                              onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn-delete">
                                🗑 Hapus
                            </button>
                        </form>
                    </div>
                </div>

            </div>

        @empty

            <div class="empty">
                <h3 style="font-size:28px; font-weight:800; margin:0;">
                    Belum Ada Produk
                </h3>

                <p style="color:#6b7280; margin-top:10px; font-size:18px;">
                    Tambahkan produk pertamamu sekarang.
                </p>

                <div style="display:flex; justify-content:center; gap:14px; margin-top:24px; flex-wrap:wrap;">
                    <a href="{{ route('seller.products.create') }}" class="btn-add">
                        ➕ Tambah Produk
                    </a>

                    <a href="{{ route('seller.orders.index') }}" class="btn-add">
                        🧾 Pesanan Masuk
                    </a>
                </div>
            </div>

        @endforelse

    </div>

</div>

</body>
</html>