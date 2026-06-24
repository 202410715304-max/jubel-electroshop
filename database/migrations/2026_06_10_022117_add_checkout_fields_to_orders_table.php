<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'user_id')) {
                $table->foreignId('user_id')
                    ->after('id')
                    ->constrained('users')
                    ->cascadeOnDelete();
            }

            if (! Schema::hasColumn('orders', 'invoice_number')) {
                $table->string('invoice_number')->nullable()->unique();
            }

            if (! Schema::hasColumn('orders', 'receiver_name')) {
                $table->string('receiver_name')->nullable();
            }

            if (! Schema::hasColumn('orders', 'phone')) {
                $table->string('phone')->nullable();
            }

            if (! Schema::hasColumn('orders', 'address')) {
                $table->text('address')->nullable();
            }

            if (! Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method')->nullable();
            }

            if (! Schema::hasColumn('orders', 'subtotal')) {
                $table->decimal('subtotal', 15, 2)->default(0);
            }

            if (! Schema::hasColumn('orders', 'shipping_cost')) {
                $table->decimal('shipping_cost', 15, 2)->default(15000);
            }

            if (! Schema::hasColumn('orders', 'total_amount')) {
                $table->decimal('total_amount', 15, 2)->default(0);
            }

            if (! Schema::hasColumn('orders', 'status')) {
                $table->string('status')->default('pending');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            foreach ([
                'user_id',
                'invoice_number',
                'receiver_name',
                'phone',
                'address',
                'payment_method',
                'subtotal',
                'shipping_cost',
                'total_amount',
                'status',
            ] as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    if ($column === 'user_id') {
                        $table->dropForeign(['user_id']);
                    }

                    $table->dropColumn($column);
                }
            }
        });
    }
};