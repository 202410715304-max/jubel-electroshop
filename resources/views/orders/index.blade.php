<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - JUBEL</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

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
            font-size: 40px;
            font-weight: 800;
            color: white;
            text-shadow: 0 3px 10px rgba(0,0,0,.25);
        }

        .hero p {
            margin: 10px 0 0;
            font-size: 17px;
            color: white;
            opacity: .95;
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

        .order-card {
            background: white;
            border-radius: 24px;
            margin-bottom: 22px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
        }

        .order-head {
            background: #fff7ed;
            padding: 22px 26px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 18px;
            border-bottom: 1px solid #fed7aa;
            flex-wrap: wrap;
        }

        .label {
            margin: 0 0 6px;
            color: #6b7280;
            font-size: 14px;
        }

        .invoice {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            color: #111827;
        }

        .badge {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 800;
        }

        .badge-pending {
            background: #fef3c7;
            color: #b45309;
        }

        .badge-paid {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge-processed {
            background: #e0e7ff;
            color: #4338ca;
        }

        .badge-shipped {
            background: #f3e8ff;
            color: #7e22ce;
        }

        .badge-completed {
            background: #dcfce7;
            color: #15803d;
        }

        .badge-cancelled {
            background: #fee2e2;
            color: #b91c1c;
        }

        .order-body {
            padding: 26px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
        }

        .info-title {
            margin: 0;
            color: #6b7280;
            font-size: 14px;
        }

        .info-value {
            margin: 7px 0 0;
            color: #111827;
            font-size: 17px;
            font-weight: 700;
        }

        .total {
            margin: 7px 0 0;
            color: #ea580c;
            font-size: 28px;
            font-weight: 800;
        }

        .detail-wrap {
            margin-top: 26px;
            text-align: right;
        }

        .detail-btn {
            display: inline-block;
            background: #ff6a00;
            color: white;
            padding: 14px 28px;
            border-radius: 14px;
            font-weight: 800;
            text-decoration: none;
            box-shadow: 0 10px 25px rgba(249, 115, 22, .35);
        }

        .empty {
            background: white;
            border-radius: 24px;
            padding: 48px 24px;
            text-align: center;
            box-shadow: 0 12px 30px rgba(0,0,0,.08);
        }

        .empty h2 {
            margin: 0;
            font-size: 26px;
            font-weight: 800;
        }

        .empty p {
            color: #6b7280;
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 30px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .detail-wrap {
                text-align: left;
            }

            .detail-btn, .back-btn {
                width: 100%;
                text-align: center;
            }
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

    <div class="hero">
        <div class="hero-row">
            <div>
                <h1>Pesanan Saya</h1>
                <p>Riwayat pembelian produk elektronik kamu di JUBEL Electroshop.</p>
            </div>

            <a href="{{ route('dashboard') }}" class="back-btn">
                ← Dashboard
            </a>
        </div>
    </div>

    @forelse ($orders as $order)
        @php
            $statusText = [
                'pending' => 'Menunggu Pembayaran',
                'paid' => 'Sudah Dibayar',
                'processed' => 'Diproses',
                'shipped' => 'Dikirim',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ][$order->status] ?? ucfirst($order->status);

            $badgeClass = [
                'pending' => 'badge-pending',
                'paid' => 'badge-paid',
                'processed' => 'badge-processed',
                'shipped' => 'badge-shipped',
                'completed' => 'badge-completed',
                'cancelled' => 'badge-cancelled',
            ][$order->status] ?? 'badge-pending';
        @endphp

        <div class="order-card">
            <div class="order-head">
                <div>
                    <p class="label">Invoice</p>
                    <h2 class="invoice">{{ $order->invoice_number }}</h2>
                </div>

                <span class="badge {{ $badgeClass }}">
                    {{ $statusText }}
                </span>
            </div>

            <div class="order-body">
                <div class="info-grid">
                    <div>
                        <p class="info-title">Tanggal Pesanan</p>
                        <p class="info-value">
                            {{ $order->created_at->format('d M Y H:i') }}
                        </p>
                    </div>

                    <div>
                        <p class="info-title">Metode Pembayaran</p>
                        <p class="info-value">{{ $order->payment_method }}</p>
                    </div>

                    <div>
                        <p class="info-title">Total Pembayaran</p>
                        <p class="total">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <div class="detail-wrap">
                    <a href="{{ route('orders.show', $order->id) }}" class="detail-btn">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>

    @empty
        <div class="empty">
            <h2>Belum Ada Pesanan</h2>
            <p>Pesanan kamu akan muncul di sini setelah checkout.</p>

            <a href="{{ route('dashboard') }}" class="detail-btn">
                Belanja Sekarang
            </a>
        </div>
    @endforelse

</div>
</body>
</html>