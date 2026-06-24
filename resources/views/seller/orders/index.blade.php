<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pesanan Masuk - JUBEL</title>
    <style>
        body { margin:0; font-family:Arial,sans-serif; background:#f3f4f6; color:#111827; }
        .wrap { max-width:1100px; margin:0 auto; padding:32px 16px; }
        .hero { background:linear-gradient(135deg,#ff7a00,#f05a00,#ef4444); color:white; padding:32px; border-radius:28px; box-shadow:0 18px 40px rgba(249,115,22,.35); margin-bottom:24px; }
        .card { background:white; border-radius:24px; padding:24px; margin-bottom:20px; box-shadow:0 12px 30px rgba(0,0,0,.08); }
        .row { display:flex; justify-content:space-between; gap:20px; flex-wrap:wrap; }
        .muted { color:#6b7280; }
        .price { color:#ea580c; font-weight:800; }
        select { padding:12px 16px; border-radius:12px; border:1px solid #d1d5db; }
        button { background:#f97316; color:white; border:0; padding:12px 22px; border-radius:12px; font-weight:800; cursor:pointer; }
        .success { background:#dcfce7; color:#15803d; padding:14px; border-radius:14px; margin-bottom:18px; }
    </style>
</head>
<body>

<x-customer-navbar />

<div class="wrap">
    <div class="hero">
        <h1>Pesanan Masuk</h1>
        <p>Kelola status pesanan dari produk yang kamu jual.</p>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @forelse($orders as $order)
        <div class="card">
            <div class="row">
                <div>
                    <p class="muted">Invoice</p>
                    <h2>{{ $order->invoice_number }}</h2>
                    <p class="muted">Pembeli: {{ $order->receiver_name }}</p>
                    <p class="muted">Alamat: {{ $order->address }}</p>
                </div>

                <div>
                    <p class="muted">Status Saat Ini</p>
                    <h2 class="price">{{ ucfirst($order->status) }}</h2>
                </div>
            </div>

            <hr>

            @foreach($order->orderItems as $item)
                @if($item->product && $item->product->seller_id == auth()->id())
                    <div class="row" style="padding:14px 0;">
                        <div>
                            <h3>{{ $item->product->name }}</h3>
                            <p class="muted">Qty: {{ $item->quantity }}</p>
                        </div>

                        <p class="price">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </p>
                    </div>
                @endif
            @endforeach

            @if($order->status == 'pending')

<form action="{{ route('seller.orders.updateStatus',$order->id) }}" method="POST">
    @csrf
    @method('PATCH')

    <input type="hidden" name="status" value="processed">

    <button class="bg-blue-500 text-white px-6 py-3 rounded-xl">
        📦 Proses Pesanan
    </button>
</form>

@elseif($order->status == 'processed')

<form action="{{ route('seller.orders.updateStatus',$order->id) }}" method="POST">
    @csrf
    @method('PATCH')

    <input type="hidden" name="status" value="shipped">

    <button class="bg-purple-500 text-white px-6 py-3 rounded-xl">
        🚚 Kirim Barang
    </button>
</form>

@elseif($order->status == 'shipped')

<form action="{{ route('seller.orders.updateStatus',$order->id) }}" method="POST">
    @csrf
    @method('PATCH')

    <input type="hidden" name="status" value="delivered">

    <button class="bg-green-500 text-white px-6 py-3 rounded-xl">
        📍 Barang Sampai
    </button>
</form>

@elseif($order->status == 'delivered')

<div class="bg-yellow-100 text-yellow-700 p-4 rounded-xl">
    ⏳ Menunggu Pembeli mengkonfirmasi pesanan.
</div>

@elseif($order->status == 'completed')

<div class="bg-green-100 text-green-700 p-4 rounded-xl">
    ✅ Pesanan Telah Selesai
</div>

@endif
        </div>
    @empty
        <div class="card" style="text-align:center;">
            <h2>Belum Ada Pesanan Masuk</h2>
            <p class="muted">Pesanan produk kamu akan muncul di sini.</p>
        </div>
    @endforelse
</div>

</body>
</html>