<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_alert_sends', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_alert_id')->constrained()->cascadeOnDelete();
            $table->foreignId('car_listing_id')->constrained()->cascadeOnDelete();
            $table->timestamp('sent_at');
            $table->unique(['stock_alert_id', 'car_listing_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_alert_sends');
    }
};
