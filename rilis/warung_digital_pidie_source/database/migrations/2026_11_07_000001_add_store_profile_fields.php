<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->string('banner')->nullable()->after('logo');
            $table->string('whatsapp', 30)->nullable()->after('banner');
            $table->string('contact_email')->nullable()->after('whatsapp');
        });
    }

    public function down(): void
    {
        Schema::table('stores', function (Blueprint $table) {
            $table->dropColumn(['banner', 'whatsapp', 'contact_email']);
        });
    }
};
