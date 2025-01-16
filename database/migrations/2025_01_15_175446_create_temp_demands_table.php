<?php

use App\Services\Demand\DemandServiceInterface;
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
            $table->text('description');
            $table->unsignedBigInteger('quantity')->nullable();
            $table->unsignedBigInteger('budget')->default(0);
            $table->text('certifications')->nullable();
            $table->text('specifications')->nullable();
            $table->string('urgency_level')->default(DemandServiceInterface::LOW_PRIORITY);
            $table->string('order_frequency')->default(DemandServiceInterface::ORDER_FREQUENCY_MONTHLY);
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
