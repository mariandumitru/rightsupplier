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
        Schema::table('temp_demands', function (Blueprint $table) {
            $table->unsignedBigInteger('budget')->nullable()->change();
            $table->string('urgency_level')->nullable()->change();
            $table->string('order_frequency')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('temp_demands', function (Blueprint $table) {
            //
        });
    }
};
