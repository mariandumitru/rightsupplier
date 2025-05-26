<?php

use App\Enums\EntityType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('billing_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->string('entity_type')->default(EntityType::COMPANY->value);
            $table->string('registration_number')->nullable(); // CUI, CIF etc
            $table->string('vat_number')->nullable();
            $table->string('company_name')->nullable();
            $table->string('legal_representative')->nullable();
            $table->string('iban')->nullable();
            $table->string('bank_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_profiles');
    }
};
