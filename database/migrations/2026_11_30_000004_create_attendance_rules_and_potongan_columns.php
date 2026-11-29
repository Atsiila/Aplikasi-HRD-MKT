<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('attendance_rules', function (Blueprint $table) {
            $table->id();
            $table->time('jam_masuk_maksimal')->default('08:00:00');
            $table->unsignedInteger('toleransi_menit')->default(0);
            $table->time('jam_pulang_minimal')->default('17:00:00');
            $table->unsignedInteger('potongan_telat')->default(50000);
            $table->boolean('potong_gaji_otomatis')->default(true);
            $table->timestamps();
        });

        Schema::table('absensis', function (Blueprint $table) {
            $table->unsignedInteger('menit_telat')->default(0)->after('note');
            $table->unsignedInteger('potongan_gaji')->default(0)->after('menit_telat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_rules');

        Schema::table('absensis', function (Blueprint $table) {
            $table->dropColumn(['menit_telat', 'potongan_gaji']);
        });
    }
};
