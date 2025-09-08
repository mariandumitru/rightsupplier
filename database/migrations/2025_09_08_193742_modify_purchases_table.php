<?php

use App\Enums\Currency;
use App\Enums\PaymentType;
use App\Enums\PurchaseType;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->after('company_id', function (Blueprint $table) {
                $table->foreignId('lead_id')->nullable();
                $table->string('type')->default(PurchaseType::Lead->value);
                $table->renameColumn('sum', 'price');
                $table->string('currency')->default(Currency::Credit->value);
                $table->string('payment_type')->default(PaymentType::Credit->value);
                $table->dropColumn('categories');
                $table->string('lead')->nullable()->change();
                $table->string('unit')->nullable()->change();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn(['lead_id', 'type', 'currency', 'payment_type']);
            $table->renameColumn('price', 'sum');
            $table->string('categories')->nullable();
        });
    }
};
