<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('car_listings', function (Blueprint $table) {
            $table->index(['published', 'archived_at', 'status', 'created_at'], 'car_listings_public_status_created_idx');
            $table->index('make');
            $table->index('body_type');
            $table->index('price');
            $table->index('year');
            $table->index('mileage');
        });
    }

    public function down(): void
    {
        Schema::table('car_listings', function (Blueprint $table) {
            $table->dropIndex('car_listings_public_status_created_idx');
            $table->dropIndex(['make']);
            $table->dropIndex(['body_type']);
            $table->dropIndex(['price']);
            $table->dropIndex(['year']);
            $table->dropIndex(['mileage']);
        });
    }
};
