<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->string('courier_name')->nullable();
            $table->string('tracking_number')->nullable();
            $table->string('shipping_proof_path')->nullable();
            $table->timestamp('shipped_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['courier_name', 'tracking_number', 'shipping_proof_path', 'shipped_at']);
        });
    }
};
