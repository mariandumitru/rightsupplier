<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offering_id');
            $table->foreignId('demand_id');
            $table->foreignId('supplier_id');
            $table->foreignId('category_id');
            $table->boolean('is_locked')->default(false);
            $table->timestamps();

            $table->index(['supplier_id', 'is_locked', 'created_at'], 'idx_opportunities_supplier_is_locked_date');
            $table->index(['supplier_id', 'category_id', 'is_locked'], 'idx_opportunities_supplier_category_is_locked');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('opportunities');
    }
};
