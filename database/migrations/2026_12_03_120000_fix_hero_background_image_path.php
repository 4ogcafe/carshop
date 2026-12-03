<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::connection()->getDriverName() !== 'mysql') {
            return;
        }

        DB::table('site_settings')
            ->where('key', 'hero_background_image')
            ->where('value', 'hero/l1scQV9Wrx2pWkbdOiCcw7pzzSNWLdsK1RtgbKze.webp')
            ->update(['value' => 'hero/UmM6Mejd8264Nj8A7y6fSEkEVrGnemEyuVncyFaG.webp']);

        Cache::forget('site_setting:hero_background_image');
    }

    public function down(): void {}
};
