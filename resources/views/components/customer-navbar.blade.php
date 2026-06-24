<nav style="background: linear-gradient(135deg,#ff7a00,#f05a00,#ef4444); box-shadow:0 10px 25px rgba(0,0,0,.18); position:sticky; top:0; z-index:999;">
    <div style="max-width:1280px; margin:0 auto; padding:0 24px;">
        <div style="height:88px; display:flex; align-items:center; justify-content:space-between;">

            <a href="{{ route('home') }}"
               style="color:white !important; font-size:42px; font-weight:800; text-decoration:none;">
                JUBEL
            </a>

            <div style="display:flex; align-items:center; gap:36px;">

                <a href="{{ route('home') }}" style="color:white !important; font-size:20px; font-weight:800; text-decoration:none;">
                    🏠 Home
                </a>

                <a href="{{ route('cart.index') }}" style="color:white !important; font-size:20px; font-weight:800; text-decoration:none;">
                    🛒 Keranjang
                </a>

                <a href="{{ route('orders.index') }}" style="color:white !important; font-size:20px; font-weight:800; text-decoration:none;">
                    📦 Pesanan Saya
                </a>

                <a href="{{ route('profile.edit') }}" style="color:white !important; font-size:20px; font-weight:800; text-decoration:none;">
                    👤 Profil
                </a>

                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf
                    <button type="submit"
                        style="background:white; color:#ea580c; border:0; padding:14px 28px; border-radius:22px; font-size:18px; font-weight:800; cursor:pointer; box-shadow:0 8px 20px rgba(0,0,0,.18);">
                        Logout
                    </button>
                </form>

            </div>

        </div>
    </div>
</nav>