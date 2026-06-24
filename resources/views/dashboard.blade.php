<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - JUBEL Electroshop</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3f4f6;
        }

        .hero {
            background: linear-gradient(135deg, #ff7a00, #f05a00, #e11d48);
            border-radius: 28px;
            padding: 36px;
            box-shadow: 0 18px 40px rgba(249, 115, 22, 0.35);
            color: white;
        }

        .hero-title {
            font-size: 40px;
            font-weight: 800;
            color: white;
            text-shadow: 0 3px 10px rgba(0,0,0,.25);
        }

        .stat-card {
            background: white;
            border-radius: 22px;
            padding: 24px;
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
            border: 1px solid #e5e7eb;
        }

        .product-card {
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
            border: 1px solid #e5e7eb;
            transition: .2s;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 18px 38px rgba(0,0,0,.12);
        }

        .btn-orange {
            background: #ff6a00;
            color: white;
            font-weight: 800;
            border-radius: 12px;
            padding: 12px;
            display: block;
            text-align: center;
        }

        .btn-orange:hover {
            background: #ea580c;
        }
    </style>
</head>

<body>

<body>

<nav style="background: linear-gradient(135deg,#ff7a00,#f05a00,#ef4444); box-shadow: 0 10px 25px rgba(0,0,0,.18); position: sticky; top: 0; z-index: 999;">
    <div style="max-width: 1280px; margin: 0 auto; padding: 0 24px;">
        <div style="height: 88px; display: flex; align-items: center; justify-content: space-between;">
            <a href="{{ route('home') }}" style="color:white; font-size:42px; font-weight:800; text-decoration:none;">JUBEL</a>

            <div style="display:flex; align-items:center; gap:34px;">
                <a href="{{ route('home') }}" style="color:white; font-size:20px; font-weight:800; text-decoration:none;">🏠 Home</a>
                <a href="{{ route('cart.index') }}" style="color:white; font-size:20px; font-weight:800; text-decoration:none;">🛒 Keranjang</a>
                <a href="{{ route('orders.index') }}" style="color:white; font-size:20px; font-weight:800; text-decoration:none;">📦 Pesanan Saya</a>
                <a href="{{ route('profile.edit') }}" style="color:white; font-size:20px; font-weight:800; text-decoration:none;">👤 Profil</a>

                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit" style="background:white; color:#ea580c; border:0; padding:14px 28px; border-radius:22px; font-size:18px; font-weight:800; cursor:pointer;">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="container">

<div class="max-w-7xl mx-auto px-4 py-8">

    <div class="hero mb-8">
        <div class="flex flex-col md:flex-row justify-between items-center gap-5">
            <div>
                <h1 class="hero-title">
                    Halo, {{ auth()->user()->name }} 👋
                </h1>

                <p class="mt-3 text-white text-lg opacity-95">
                    Selamat datang di JUBEL Electroshop Marketplace.
                </p>
            </div>

            <a href="{{ route('orders.index') }}"
               class="bg-white/20 backdrop-blur-md border border-white/30 px-6 py-4 rounded-2xl shadow-lg hover:bg-white/30 transition">
                <span class="text-white font-extrabold text-lg">
                    🛒 Customer Dashboard
                </span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-5 mb-8">
        <a href="{{ route('home') }}" class="stat-card block hover:shadow-xl transition">
            <p class="text-gray-500 font-medium">Total Produk</p>
            <h2 class="text-4xl font-extrabold text-orange-600 mt-2">
                {{ $totalProducts }}
            </h2>
        </a>

        <a href="{{ route('orders.index') }}" class="stat-card block hover:shadow-xl transition">
            <p class="text-gray-500 font-medium">Pesanan Saya</p>
            <h2 class="text-4xl font-extrabold text-blue-600 mt-2">
                {{ $myOrders }}
            </h2>
        </a>

        <a href="{{ route('orders.index') }}" class="stat-card block hover:shadow-xl transition">
            <p class="text-gray-500 font-medium">Pending</p>
            <h2 class="text-4xl font-extrabold text-yellow-600 mt-2">
                {{ $pendingOrders }}
            </h2>
        </a>

        <a href="{{ route('orders.index') }}" class="stat-card block hover:shadow-xl transition">
            <p class="text-gray-500 font-medium">Selesai</p>
            <h2 class="text-4xl font-extrabold text-green-600 mt-2">
                {{ $completedOrders }}
            </h2>
        </a>

        <a href="{{ route('cart.index') }}" class="stat-card block hover:shadow-xl transition">
            <p class="text-gray-500 font-medium">Keranjang</p>
            <h2 class="text-2xl font-extrabold text-orange-600 mt-3">
                Lihat →
            </h2>
        </a>
    </div>

    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900">
                Flash Sale Elektronik
            </h2>
            <p class="text-gray-500 mt-1">
                Produk terbaru pilihan JUBEL Electroshop.
            </p>
        </div>

        <a href="{{ route('home') }}"
           class="text-orange-600 hover:text-orange-700 font-extrabold">
            Lihat Semua →
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @forelse($latestProducts as $product)
            <div class="product-card">

                <div class="h-44 bg-gray-100 overflow-hidden">
                    <img src="{{ asset('storage/' . $product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover">
                </div>

                <div class="p-5">
                    <p class="text-xs text-gray-500 uppercase font-semibold">
                        {{ $product->brand->name ?? 'No Brand' }}
                    </p>

                    <h3 class="font-extrabold text-lg mt-1 text-gray-900 min-h-[56px]">
                        {{ $product->name }}
                    </h3>

                    <p class="text-orange-600 text-2xl font-extrabold mt-2">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    <p class="text-sm text-gray-500 mt-1">
                        Stok: {{ $product->stock }}
                    </p>

                    <div class="mt-5 space-y-2">
                        <a href="{{ route('product.detail', $product->id) }}"
                           class="block w-full text-center bg-gray-200 hover:bg-gray-300 py-3 rounded-xl font-bold">
                            Detail
                        </a>

                        @if($product->stock > 0)
                            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full btn-orange">
                                    + Keranjang
                                </button>
                            </form>
                        @else
                            <button disabled class="w-full bg-gray-300 text-gray-600 py-3 rounded-xl font-bold">
                                Stok Habis
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-4 bg-white rounded-3xl shadow p-10 text-center">
                <h3 class="text-2xl font-extrabold">Belum Ada Produk</h3>
                <p class="text-gray-500 mt-2">
                    Silakan tambahkan produk melalui panel admin.
                </p>
            </div>
        @endforelse
    </div>

</div>

</body>
</html>