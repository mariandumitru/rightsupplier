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
        Schema::dropIfExists('subscription_items');
        Schema::dropIfExists('subscription');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(
                [
                    'stripe_account_id',
                    'stripe_customer_id',
                    'stripe_account_enabled',
                    'pm_type',
                    'pm_last_four',
                    'trial_ends_at',
                ]
            );

            $table->string('stripe_id')
                  ->after('company_id')
                  ->nullable()
                  ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
