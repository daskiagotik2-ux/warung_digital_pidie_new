<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipping_rates', function (Blueprint $table) {
            $table->id();
            $table->string('district')->unique();
            $table->unsignedBigInteger('cost')->default(15000);
            $table->timestamps();
        });

        $now = now();
        DB::table('shipping_rates')->insert(array_map(
            fn (string $district) => [
                'district' => $district,
                'cost' => 15000,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            ['Sigli', 'Mutiara', 'Mutiara Timur', 'Sakti', 'Padang Tiji', 'Delima', 'Tangse', 'Glumpang Tiga', 'Pidie lainnya']
        ));
    }

    public function down(): void
    {
        Schema::dropIfExists('shipping_rates');
    }
};
