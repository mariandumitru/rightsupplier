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
        Schema::table('pending_subcategories', function (Blueprint $table) {
            $table->after('type', function (Blueprint $table) {
                $table->unsignedBigInteger('quantity')->default(1);
                $table->unsignedBigInteger('budget')->default(0);
                $table->text('certifications')->nullable();
                $table->text('specifications')->nullable();
                $table->string('urgency_level')->default(DemandServiceInterface::LOW_PRIORITY);
                $table->string('order_frequency')->default(DemandServiceInterface::ORDER_FREQUENCY_MONTHLY);
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pending_subcategories', function (Blueprint $table) {
            //
        });
    }
};
