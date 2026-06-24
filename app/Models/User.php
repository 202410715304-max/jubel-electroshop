<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles; // <--- TAMBAHKAN BARIS INI

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles; // <--- TAMBAHKAN HasRoles DI SINI

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'seller_verified',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Produk milik penjual
     */
    public function produk()
    {
        return $this->hasMany(Product::class, 'seller_id');
    }

    /**
     * Pesanan milik pembeli
     */
    public function pesanan()
    {
        return $this->hasMany(Order::class, 'buyer_id');
    }

    /**
     * Review pengguna
     */
    public function review()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Wishlist pengguna
     */
    public function wishlist()
    {
        return $this->hasMany(Wishlist::class);
    }

    // ... (sisa kodenya biarkan saja)
}