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
        Schema::dropIfExists('purchases');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('purchases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id');
            $table->foreignId('lead_id')->nullable();
            $table->string('type')->default('lead');
            $table->string('payment_type')->default('credit');
            $table->string('currency')->default('CREDIT');
            $table->unsignedBigInteger('price');
            $table->timestamp('purchased_at');
            $table->timestamps();
        });
    }
};
