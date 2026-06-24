<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('order_items', 'order_id')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->unsignedBigInteger('order_id')->nullable();
            });
        }

        if (! Schema::hasColumn('order_items', 'product_id')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->unsignedBigInteger('product_id')->nullable();
            });
        }

        if (! Schema::hasColumn('order_items', 'quantity')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->integer('quantity')->default(1);
            });
        }

        if (! Schema::hasColumn('order_items', 'price')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->decimal('price', 15, 2)->default(0);
            });
        }

        if (! Schema::hasColumn('order_items', 'subtotal')) {
            Schema::table('order_items', function (Blueprint $table) {
                $table->decimal('subtotal', 15, 2)->default(0);
            });
        }
    }

    public function down(): void
    {
        //
    }
};