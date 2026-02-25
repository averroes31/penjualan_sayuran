<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('carts', function (Blueprint $table) {

            // CEK DULU BIAR TIDAK DOUBLE
            if (!Schema::hasColumn('carts', 'user_id')) {
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            }

            if (!Schema::hasColumn('carts', 'product_id')) {
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            }

            if (!Schema::hasColumn('carts', 'qty')) {
                $table->integer('qty');
            }

        });
    }

    public function down(): void
    {
        Schema::table('carts', function (Blueprint $table) {

            if (Schema::hasColumn('carts', 'user_id')) {
                $table->dropForeign(['user_id']);
                $table->dropColumn('user_id');
            }

            if (Schema::hasColumn('carts', 'product_id')) {
                $table->dropForeign(['product_id']);
                $table->dropColumn('product_id');
            }

            if (Schema::hasColumn('carts', 'qty')) {
                $table->dropColumn('qty');
            }

        });
    }
};