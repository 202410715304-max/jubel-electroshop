<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - JUBEL</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
<div class="max-w-6xl mx-auto px-4 py-8">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            🛒 Keranjang Belanja
        </h1>

        <a href="{{ route('dashboard') }}"
           class="text-orange-600 font-bold hover:text-orange-700">
            ← Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if (!$cart || $items->count() == 0)
        <div class="bg-white rounded-2xl shadow p-10 text-center">
            <h2 class="text-2xl font-bold mb-2">
                Keranjang masih kosong
            </h2>

            <p class="text-gray-500 mb-5">
                Yuk pilih barang elektronik favorit kamu.
            </p>

            <a href="{{ route('dashboard') }}"
               class="inline-block bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg font-bold">
                Belanja Sekarang
            </a>
        </div>
    @else
        <div class="bg-white rounded-2xl shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-orange-500 text-white">
                        <tr>
                            <th class="p-4 text-left">Produk</th>
                            <th class="p-4 text-left">Harga</th>
                            <th class="p-4 text-left">Jumlah</th>
                            <th class="p-4 text-left">Subtotal</th>
                            <th class="p-4 text-left">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php $total = 0; @endphp

                        @foreach ($items as $item)
                            @php
                                $subtotal = $item->product->price * $item->quantity;
                                $total += $subtotal;
                            @endphp

                            <tr class="border-b">
                                <td class="p-4">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ asset('storage/' . $item->product->image) }}"
                                             class="w-20 h-20 object-cover rounded-lg">

                                        <div>
                                            <h3 class="font-bold">
                                                {{ $item->product->name }}
                                            </h3>

                                            <p class="text-sm text-gray-500">
                                                {{ $item->product->brand->name ?? 'No Brand' }}
                                            </p>
                                        </div>
                                    </div>
                                </td>

                                <td class="p-4">
                                    Rp {{ number_format($item->product->price, 0, ',', '.') }}
                                </td>

                                <td class="p-4">
                                    <form action="{{ route('cart.update', $item->id) }}"
                                          method="POST"
                                          class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')

                                        <input type="number"
                                               name="quantity"
                                               value="{{ $item->quantity }}"
                                               min="1"
                                               class="w-20 border rounded px-2 py-1">

                                        <button class="bg-blue-600 text-white px-3 py-1 rounded">
                                            Update
                                        </button>
                                    </form>
                                </td>

                                <td class="p-4 font-bold text-orange-600">
                                    Rp {{ number_format($subtotal, 0, ',', '.') }}
                                </td>

                                <td class="p-4">
                                    <form action="{{ route('cart.remove', $item->id) }}"
                                          method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button class="bg-red-600 text-white px-3 py-1 rounded"
                                                onclick="return confirm('Hapus produk ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-6 flex flex-col md:flex-row justify-between items-center gap-4">
                <h2 class="text-2xl font-extrabold">
                    Total:
                    <span class="text-orange-600">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </h2>

                <a href="{{ route('checkout.index') }}"
                   class="bg-orange-500 hover:bg-orange-600 text-white px-8 py-3 rounded-lg font-bold">
                    Checkout
                </a>
            </div>
        </div>
    @endif

</div>
</body>
</html>