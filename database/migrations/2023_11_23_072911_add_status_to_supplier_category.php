<?php

use App\Services\Lead\LeadsServiceInterface;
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
        Schema::table('supplier_category', function (Blueprint $table) {
            $table->string('status')->default(LeadsServiceInterface::STATUS_LEAD_LOCKED);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('supplier_category', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
