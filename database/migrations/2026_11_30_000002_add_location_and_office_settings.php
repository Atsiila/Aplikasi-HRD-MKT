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
        Schema::create('office_settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kantor')->default('Kantor Utama');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->unsignedInteger('radius_meters')->default(100);
            $table->timestamps();
        });

        Schema::table('absensis', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('face_distance');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->float('distance_meters')->nullable()->after('longitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('office_settings');

        Schema::table('absensis', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'distance_meters']);
        });
    }
};
