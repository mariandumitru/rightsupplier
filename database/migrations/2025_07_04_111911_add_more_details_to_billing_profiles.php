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
        Schema::table('billing_profiles', function (Blueprint $table) {
            $table->after('legal_representative', function (Blueprint $table) {
                $table->boolean('vat_payer')->nullable()->default(false);
                $table->text('full_address')->nullable();
                $table->string('phone')->nullable();
                $table->string('post_code')->nullable();
                $table->string('caen')->nullable();
                $table->text('address')->nullable();
                $table->string('state')->nullable();
                $table->string('city')->nullable();
                $table->string('country')->nullable();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('billing_profiles', function (Blueprint $table) {
            $table->dropColumn(
                [
                    'vat_payer',
                    'full_address',
                    'phone',
                    'post_code',
                    'caen',
                    'address',
                    'state',
                    'city',
                    'country',
                ]
            );
        });
    }
};
