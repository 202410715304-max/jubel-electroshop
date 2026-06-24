<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - JUBEL Electroshop</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
<div class="max-w-6xl mx-auto px-4 py-8">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Checkout
        </h1>

        <a href="{{ route('cart.index') }}"
           class="text-orange-600 font-bold hover:text-orange-700">
            ← Kembali ke Keranjang
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <div class="lg:col-span-2 bg-white rounded-2xl shadow p-6">
            <h2 class="text-xl font-bold mb-4">
                Data Pengiriman
            </h2>

            <form action="{{ route('checkout.store') }}" method="POST">
                @csrf

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Nama Penerima</label>
                    <input type="text"
                           name="receiver_name"
                           value="{{ old('receiver_name', auth()->user()->name) }}"
                           class="w-full border rounded-lg px-4 py-2"
                           required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Nomor HP</label>
                    <input type="text"
                           name="phone"
                           value="{{ old('phone') }}"
                           class="w-full border rounded-lg px-4 py-2"
                           placeholder="Contoh: 08123456789"
                           required>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Alamat Lengkap</label>
                    <textarea name="address"
                              rows="4"
                              class="w-full border rounded-lg px-4 py-2"
                              placeholder="Masukkan alamat lengkap pengiriman"
                              required>{{ old('address') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-1">Metode Pembayaran</label>
                    <select name="payment_method"
                            class="w-full border rounded-lg px-4 py-2"
                            required>
                        <option value="">-- Pilih Metode Pembayaran --</option>
                        <option value="COD">COD / Bayar di Tempat</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="E-Wallet">E-Wallet</option>
                    </select>
                </div>

                <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-lg font-bold">
                    Buat Pesanan
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl shadow p-6">
            <h2 class="text-xl font-bold mb-4">
                Ringkasan Pesanan
            </h2>

            <div class="space-y-4">
                @foreach ($items as $item)
                    <div class="flex gap-3 border-b pb-3">
                        <img src="{{ asset('storage/' . $item->product->image) }}"
                             class="w-16 h-16 object-cover rounded-lg">

                        <div class="flex-1">
                            <h3 class="font-semibold text-sm">
                                {{ $item->product->name }}
                            </h3>

                            <p class="text-xs text-gray-500">
                                {{ $item->quantity }} x Rp {{ number_format($item->product->price, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-5 space-y-2 text-sm">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                </div>

                <div class="flex justify-between">
                    <span>Ongkir</span>
                    <span>Rp {{ number_format($shippingCost, 0, ',', '.') }}</span>
                </div>

                <hr>

                <div class="flex justify-between font-bold text-lg">
                    <span>Total</span>
                    <span class="text-orange-600">
                        Rp {{ number_format($total, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

    </div>

</div>
</body>
</html>