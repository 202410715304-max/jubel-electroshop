<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            if (! Schema::hasColumn('products', 'seller_id')) {
                $table->foreignId('seller_id')->nullable()->constrained('users')->cascadeOnDelete();
            }

            if (! Schema::hasColumn('products', 'description')) {
                $table->text('description')->nullable();
            }

            if (! Schema::hasColumn('products', 'slug')) {
                $table->string('slug')->nullable();
            }

            if (! Schema::hasColumn('products', 'weight')) {
                $table->integer('weight')->default(1000);
            }

            if (! Schema::hasColumn('products', 'warranty_month')) {
                $table->integer('warranty_month')->default(0);
            }

            if (! Schema::hasColumn('products', 'featured')) {
                $table->boolean('featured')->default(false);
            }

            if (! Schema::hasColumn('products', 'status')) {
                $table->enum('status', ['active', 'inactive'])->default('active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            foreach (['seller_id', 'description', 'slug', 'weight', 'warranty_month', 'featured', 'status'] as $column) {
                if (Schema::hasColumn('products', $column)) {
                    if ($column === 'seller_id') {
                        $table->dropForeign(['seller_id']);
                    }

                    $table->dropColumn($column);
                }
            }
        });
    }
};