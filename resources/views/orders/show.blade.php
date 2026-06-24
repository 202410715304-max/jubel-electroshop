<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan - JUBEL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f3f4f6;
            font-family: 'Poppins', sans-serif;
            color: #111827;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
            padding: 32px 16px;
        }

        .hero {
            background: linear-gradient(135deg, #ff7a00, #f05a00, #e11d48);
            border-radius: 28px;
            padding: 36px;
            margin-bottom: 28px;
            box-shadow: 0 18px 40px rgba(249, 115, 22, 0.35);
            color: white;
        }

        .hero-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .hero h1 {
            margin: 0;
            font-size: 38px;
            font-weight: 800;
            color: white;
        }

        .back-btn {
            display: inline-block;
            background: white;
            color: #ea580c;
            padding: 13px 24px;
            border-radius: 14px;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 10px 25px rgba(0,0,0,.15);
        }

        .grid {
            display: grid;
            grid-template-columns: 1.4fr .8fr;
            gap: 22px;
        }

        .card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
            border: 1px solid #e5e7eb;
            overflow: hidden;
            margin-bottom: 22px;
        }

        .card-header {
            padding: 22px 26px;
            background: #fff7ed;
            border-bottom: 1px solid #fed7aa;
        }

        .card-header h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
        }

        .card-body {
            padding: 26px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            padding: 12px 0;
            border-bottom: 1px dashed #e5e7eb;
        }

        .label {
            color: #6b7280;
            font-size: 14px;
        }

        .value {
            font-weight: 700;
            text-align: right;
        }

        .badge {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 800;
            background: #fef3c7;
            color: #b45309;
        }

        .product-item {
            display: flex;
            gap: 18px;
            padding: 20px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .product-img {
            width: 110px;
            height: 110px;
            border-radius: 18px;
            object-fit: cover;
            background: #f3f4f6;
        }

        .product-name {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
        }

        .product-meta {
            margin: 8px 0 0;
            color: #6b7280;
        }

        .product-price {
            margin-top: 12px;
            color: #ea580c;
            font-weight: 800;
            font-size: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            color: #374151;
        }

        .summary-total {
            margin-top: 14px;
            padding-top: 18px;
            border-top: 2px solid #fed7aa;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .summary-total span:last-child {
            color: #ea580c;
            font-size: 28px;
            font-weight: 800;
        }

        .success {
            background: #dcfce7;
            color: #15803d;
            padding: 14px;
            border-radius: 14px;
            margin-top: 16px;
            font-weight: 800;
        }

        .error {
            background: #fee2e2;
            color: #b91c1c;
            padding: 14px;
            border-radius: 14px;
            margin-top: 16px;
            font-weight: 800;
        }

        .btn-complete {
            width: 100%;
            background: #16a34a;
            color: white;
            border: 0;
            padding: 16px;
            border-radius: 16px;
            font-size: 18px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 18px;
        }

        @media (max-width: 900px) {
            .grid { grid-template-columns: 1fr; }
        }
    </style>
</head>

<body>

<x-customer-navbar />

<div class="container">

    <div class="hero">
        <div class="hero-row">
            <div>
                <h1>Detail Pesanan</h1>
                <p>{{ $order->invoice_number }}</p>
            </div>

            <a href="{{ route('orders.index') }}" class="back-btn">
                ← Pesanan Saya
            </a>
        </div>
    </div>

    <div class="grid">

        <div>
            <div class="card">
                <div class="card-header">
                    <h2>Produk Dibeli</h2>
                </div>

                <div class="card-body">
                    @foreach ($order->orderItems as $item)
                        <div class="product-item">
                            <img
                                src="{{ asset('storage/' . ($item->product->image ?? '')) }}"
                                class="product-img"
                                alt="{{ $item->product->name ?? 'Produk' }}"
                            >

                            <div>
                                <h3 class="product-name">
                                    {{ $item->product->name ?? 'Produk sudah dihapus' }}
                                </h3>

                                <p class="product-meta">
                                    Qty: {{ $item->quantity }} barang
                                </p>

                                <p class="product-meta">
                                    Harga satuan: Rp {{ number_format($item->price, 0, ',', '.') }}
                                </p>

                                <div class="product-price">
                                    Subtotal: Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Alamat Pengiriman</h2>
                </div>

                <div class="card-body">
                    <div class="info-row">
                        <span class="label">Nama Penerima</span>
                        <span class="value">{{ $order->receiver_name }}</span>
                    </div>

                    <div class="info-row">
                        <span class="label">Nomor HP</span>
                        <span class="value">{{ $order->phone }}</span>
                    </div>

                    <div class="info-row">
                        <span class="label">Alamat</span>
                        <span class="value">{{ $order->address }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="card">
                <div class="card-header">
                    <h2>Informasi Pesanan</h2>
                </div>

                <div class="card-body">
                    <div class="info-row">
                        <span class="label">Invoice</span>
                        <span class="value">{{ $order->invoice_number }}</span>
                    </div>

                    <div class="info-row">
                        <span class="label">Tanggal</span>
                        <span class="value">{{ $order->created_at->format('d M Y H:i') }}</span>
                    </div>

                    <div class="info-row">
                        <span class="label">Status</span>
                        <span class="value">
                            <span class="badge">
                                {{ ucfirst($order->status) }}
                            </span>
                        </span>
                    </div>

                    <div class="info-row">
                        <span class="label">Pembayaran</span>
                        <span class="value">{{ $order->payment_method }}</span>
                    </div>

                    @if(session('success'))
                        <div class="success">{{ session('success') }}</div>
                    @endif

                    @if(session('error'))
                        <div class="error">{{ session('error') }}</div>
                    @endif

                    @if($order->status == 'delivered')
                        <form action="{{ route('orders.complete', $order->id) }}" method="POST">
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="btn-complete">
                                ✅ Pesanan Diterima
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Ringkasan Pembayaran</h2>
                </div>

                <div class="card-body">
                    <div class="summary-row">
                        <span>Subtotal Produk</span>
                        <strong>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</strong>
                    </div>

                    <div class="summary-row">
                        <span>Ongkir</span>
                        <strong>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</strong>
                    </div>

                    <div class="summary-total">
                        <span>Total</span>
                        <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>