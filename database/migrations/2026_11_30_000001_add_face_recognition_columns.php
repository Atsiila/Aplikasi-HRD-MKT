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
        Schema::table('users', function (Blueprint $table) {
            $table->longText('face_descriptor')->nullable()->after('google_id');
            $table->string('face_photo')->nullable()->after('face_descriptor');
        });

        Schema::table('absensis', function (Blueprint $table) {
            $table->string('metode_absen')->default('manual')->after('photo');
            $table->float('face_distance')->nullable()->after('metode_absen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['face_descriptor', 'face_photo']);
        });

        Schema::table('absensis', function (Blueprint $table) {
            $table->dropColumn(['metode_absen', 'face_distance']);
        });
    }
};
