<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JUBEL Marketplace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100">

<nav class="bg-gradient-to-r from-orange-500 via-orange-600 to-red-500 shadow-xl sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4">

        <div class="flex flex-col lg:flex-row lg:items-center gap-5">

            <a href="{{ route('home') }}" class="text-4xl font-extrabold text-white tracking-wide">
                JUBEL
            </a>

            <form action="{{ route('home') }}" method="GET" class="flex-1 flex shadow-lg rounded-2xl overflow-hidden">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari laptop, TV, kulkas, mesin cuci, AC..."
                    class="w-full px-5 py-4 text-gray-800 outline-none"
                >

                <button type="submit"
                    class="bg-orange-800 hover:bg-orange-900 px-7 text-white font-extrabold">
                    🔍
                </button>
            </form>

            @guest
                <div class="flex items-center gap-4">
                    <a href="{{ route('login') }}"
                       class="text-white font-extrabold hover:text-yellow-200">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-white text-orange-600 px-6 py-3 rounded-2xl font-extrabold shadow-lg hover:bg-orange-50">
                        Register
                    </a>
                </div>
            @endguest

            @auth
                <div class="flex items-center gap-5 flex-wrap">

                    <a href="{{ route('cart.index') }}" class="text-white font-extrabold hover:text-yellow-200">
                        🛒 Keranjang
                    </a>

                    <a href="{{ route('orders.index') }}" class="text-white font-extrabold hover:text-yellow-200">
                        📦 Pesanan
                    </a>

                    @if(auth()->user()->role === 'seller')
                        <a href="{{ route('seller.dashboard') }}" class="text-white font-extrabold hover:text-yellow-200">
                            🏪 Seller
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="text-white font-extrabold hover:text-yellow-200">
                            Dashboard
                        </a>
                    @endif

                    <span class="bg-white text-orange-600 px-5 py-3 rounded-2xl font-extrabold shadow">
                        {{ auth()->user()->name }}
                    </span>

                </div>
            @endauth

        </div>
    </div>
</nav>

<section class="max-w-7xl mx-auto px-4 pt-8">
    <div class="bg-gradient-to-r from-orange-500 via-orange-600 to-red-500 rounded-3xl shadow-2xl overflow-hidden">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-center p-8 lg:p-12">

            <div>
                <span class="bg-white/20 text-white px-4 py-2 rounded-full font-bold">
                    🔥 JUBEL ELECTROSHOP
                </span>

                <h1 class="text-4xl lg:text-6xl font-extrabold text-white mt-5 leading-tight">
                    Belanja Elektronik Jadi Lebih Mudah
                </h1>

                <p class="text-orange-100 text-lg mt-4">
                    Temukan berbagai produk elektronik seperti laptop, TV, kulkas, mesin cuci, AC, dan perangkat rumah tangga lainnya.
                </p>

                <div class="flex flex-wrap gap-4 mt-7">
                    <a href="#produk"
                       class="bg-white text-orange-600 px-7 py-4 rounded-2xl font-extrabold shadow-lg hover:bg-orange-50">
                        Mulai Belanja
                    </a>

                    @guest
                        <a href="{{ route('register') }}"
                           class="bg-black/20 text-white border border-white/30 px-7 py-4 rounded-2xl font-extrabold hover:bg-black/30">
                            Daftar Sekarang
                        </a>
                    @endguest
                </div>
            </div>

            <div class="bg-white/15 rounded-3xl p-8 text-center">
                <div class="text-8xl mb-4">💻</div>

                <h2 class="text-white text-3xl font-extrabold">
                    Flash Sale Elektronik
                </h2>

                <p class="text-orange-100 mt-2">
                    Produk terbaru dan pilihan terbaik dari seller JUBEL.
                </p>

                <div class="grid grid-cols-3 gap-3 mt-6">
                    <div class="bg-white rounded-2xl p-4">
                        <p class="text-3xl">📺</p>
                        <p class="text-sm font-bold text-gray-700 mt-1">TV</p>
                    </div>

                    <div class="bg-white rounded-2xl p-4">
                        <p class="text-3xl">❄️</p>
                        <p class="text-sm font-bold text-gray-700 mt-1">Kulkas</p>
                    </div>

                    <div class="bg-white rounded-2xl p-4">
                        <p class="text-3xl">🧺</p>
                        <p class="text-sm font-bold text-gray-700 mt-1">Mesin Cuci</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 py-8">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">

        <div class="bg-white rounded-2xl shadow p-5 flex items-center gap-4">
            <div class="text-4xl">🚚</div>
            <div>
                <h3 class="font-extrabold text-gray-900">Pengiriman</h3>
                <p class="text-gray-500 text-sm">Cepat dan aman</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow p-5 flex items-center gap-4">
            <div class="text-4xl">🛡️</div>
            <div>
                <h3 class="font-extrabold text-gray-900">Aman</h3>
                <p class="text-gray-500 text-sm">Data terlindungi</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow p-5 flex items-center gap-4">
            <div class="text-4xl">🏪</div>
            <div>
                <h3 class="font-extrabold text-gray-900">Seller</h3>
                <p class="text-gray-500 text-sm">Banyak pilihan toko</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow p-5 flex items-center gap-4">
            <div class="text-4xl">💳</div>
            <div>
                <h3 class="font-extrabold text-gray-900">Checkout</h3>
                <p class="text-gray-500 text-sm">Mudah digunakan</p>
            </div>
        </div>

    </div>
</section>

<section id="produk" class="max-w-7xl mx-auto px-4 pb-12">

    <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3 mb-6">
        <div>
            <h2 class="text-4xl font-extrabold text-gray-900">
                Produk Elektronik Terbaru
            </h2>

            <p class="text-gray-500 mt-2">
                Pilihan produk terbaru yang tersedia di marketplace JUBEL.
            </p>
        </div>

        @if(request('search'))
            <a href="{{ route('home') }}" class="text-orange-600 font-extrabold">
                Reset pencarian
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

        @forelse ($products as $product)
            <div class="bg-white rounded-3xl shadow hover:shadow-2xl transition overflow-hidden border border-gray-100 group">

                <div class="relative h-56 bg-gray-100 overflow-hidden">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    @else
                        <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-500">
                            No Image
                        </div>
                    @endif

                    <span class="absolute top-3 left-3 bg-red-500 text-white text-xs px-3 py-1 rounded-full font-extrabold">
                        FLASH SALE
                    </span>

                    @if($product->stock > 0)
                        <span class="absolute top-3 right-3 bg-green-500 text-white text-xs px-3 py-1 rounded-full font-extrabold">
                            TERSEDIA
                        </span>
                    @else
                        <span class="absolute top-3 right-3 bg-gray-600 text-white text-xs px-3 py-1 rounded-full font-extrabold">
                            HABIS
                        </span>
                    @endif
                </div>

                <div class="p-5">

                    <p class="text-xs text-gray-500 uppercase font-bold">
                        {{ $product->brand->name ?? 'No Brand' }}
                    </p>

                    <h3 class="font-extrabold text-lg text-gray-900 mt-1 min-h-[56px]">
                        {{ $product->name }}
                    </h3>

                    <p class="text-orange-600 text-2xl font-extrabold mt-2">
                        Rp {{ number_format($product->price, 0, ',', '.') }}
                    </p>

                    <div class="flex items-center justify-between mt-2">
                        <p class="text-gray-500 text-sm">
                            Stok: {{ $product->stock }}
                        </p>

                        <p class="text-yellow-500 text-sm font-bold">
                            ⭐ 4.9
                        </p>
                    </div>

                    <div class="mt-5 grid grid-cols-1 gap-2">
                        <a href="{{ route('product.detail', $product) }}"
                           class="block text-center w-full bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-xl font-extrabold transition">
                            Lihat Produk
                        </a>

                        @auth
                            @if($product->stock > 0)
                                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                            class="w-full bg-gray-900 hover:bg-black text-white py-3 rounded-xl font-extrabold transition">
                                        + Keranjang
                                    </button>
                                </form>
                            @else
                                <button disabled
                                        class="w-full bg-gray-300 text-gray-500 py-3 rounded-xl font-extrabold cursor-not-allowed">
                                    Stok Habis
                                </button>
                            @endif
                        @else
                            <a href="{{ route('login') }}"
                               class="block text-center w-full bg-gray-900 hover:bg-black text-white py-3 rounded-xl font-extrabold transition">
                                Login untuk Beli
                            </a>
                        @endauth
                    </div>

                </div>

            </div>
        @empty
            <div class="col-span-4 bg-white rounded-3xl shadow p-12 text-center">
                <div class="text-6xl mb-4">🔍</div>
                <h3 class="text-2xl font-extrabold text-gray-900">Produk tidak ditemukan</h3>
                <p class="text-gray-500 mt-2">
                    Coba gunakan kata kunci lain.
                </p>
            </div>
        @endforelse

    </div>

</section>

</body>
</html>