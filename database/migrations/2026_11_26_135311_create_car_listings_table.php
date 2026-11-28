<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('car_listings', function (Blueprint $table) {
            $table->id();
            $table->string('make');
            $table->string('model');
            $table->smallInteger('year');
            $table->unsignedInteger('mileage');
            $table->unsignedInteger('price');
            $table->string('fuel_type'); // gasoline, hybrid, ev, diesel
            $table->string('transmission'); // at, mt
            $table->string('body_color');
            $table->string('body_type');
            $table->date('inspection_expiry')->nullable();
            $table->string('condition_grade')->nullable();
            $table->text('description_ja');
            $table->text('description_en')->nullable();
            $table->string('video_url')->nullable();
            $table->string('vehicle_history_pdf')->nullable();
            $table->json('photos')->nullable(); // array of paths
            $table->enum('status', ['available', 'reserved', 'sold'])->default('available');
            $table->boolean('published')->default(false);
            $table->timestamp('sold_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('car_listings');
    }
};
