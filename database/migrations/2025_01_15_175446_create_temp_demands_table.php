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
        Schema::create('temp_demands', function (Blueprint $table) {
            $table->id();
            $table->uuid();
            $table->foreignId('category_id');
            $table->foreignId('subcategory_id');
            $table->string('description');
            $table->string('quantity');
            $table->string('budget');
            $table->string('certifications');
            $table->string('specifications');
            $table->string('urgency_level');
            $table->string('order_frequency');
            $table->timestamps();

            $table->index('uuid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('temp_demands');
    }
};
