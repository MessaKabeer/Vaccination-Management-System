<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Purane 'vaccine_name' column ko hata kar naya 'vaccine_id' add karein
            $table->dropColumn('vaccine_name');
            $table->foreignId('vaccine_id')->nullable()->constrained('vaccines')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['vaccine_id']);
            $table->dropColumn('vaccine_id');
            $table->string('vaccine_name')->nullable();
        });
    }
};