<!DOCTYPE html>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }}</title>

```
<script src="https://cdn.tailwindcss.com"></script>
```

</head>
<body class="bg-gray-100">

```
<nav class="bg-orange-500 shadow-lg">
    <div class="container mx-auto px-6 py-4">
        <a href="/" class="text-3xl font-bold text-white">
            JUBEL
        </a>
    </div>
</nav>

<div class="container mx-auto py-10 px-4">

    <a href="/" class="text-orange-500 font-semibold">
        ← Kembali ke Beranda
    </a>

    <div class="bg-white rounded-xl shadow mt-4 p-6">

        <div class="grid md:grid-cols-2 gap-8">

            <div>
                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="w-full rounded-lg"
                >
            </div>

            <div>

                <h1 class="text-3xl font-bold">
                    {{ $product->name }}
                </h1>

                <p class="text-orange-500 text-3xl font-bold mt-4">
                    Rp {{ number_format($product->price, 0, ',', '.') }}
                </p>

                <p class="mt-3 text-gray-600">
                    Stok tersedia: {{ $product->stock }}
                </p>

                <a
                    href="{{ route('product.buy', $product) }}"
                    class="inline-block mt-6 bg-orange-500 hover:bg-orange-600 text-white px-6 py-3 rounded-lg"
                >
                    Beli Sekarang
                </a>

            </div>

        </div>

    </div>

</div>
```

</body>
</html>
