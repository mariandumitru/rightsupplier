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
        Schema::table('categories', function (Blueprint $table) {
            $table->index('slug');
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('name');
        });

        Schema::table('demands', function (Blueprint $table) {
            $table->index('subcategory_id');
            $table->index('company_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('email');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->index('supplier_id');
            $table->index('buyer_id');
        });

        Schema::table('offerings', function (Blueprint $table) {
            $table->index('subcategory_id');
            $table->index('company_id');
        });

        Schema::table('membership_invitations', function (Blueprint $table) {
            $table->index('name');
            $table->index('receiver_email');
            $table->index('channel');
            $table->index('status');
        });

        Schema::table('subcategories', function (Blueprint $table) {
            $table->index('category_id');
        });

        Schema::table('searches', function (Blueprint $table) {
            $table->index('keyword');
        });

//        Schema::table('notifications_history', function (Blueprint $table) {
//            $table->index('name');
//            $table->index('created_at');
//        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->index('slug');
        });

        Schema::table('settings', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('name');
        });

        Schema::table('demands', function (Blueprint $table) {
            $table->index('subcategory_id');
            $table->index('company_id');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('email');
        });

        Schema::table('leads', function (Blueprint $table) {
            $table->dropIndex('supplier_id');
            $table->dropIndex('buyer_id');
        });

        Schema::table('offerings', function (Blueprint $table) {
            $table->dropIndex('subcategory_id');
            $table->dropIndex('company_id');
        });

        Schema::table('membership_invitations', function (Blueprint $table) {
            $table->dropIndex('name');
            $table->dropIndex('receiver_email');
            $table->dropIndex('chanel');
            $table->dropIndex('status');
        });

        Schema::table('subcategories', function (Blueprint $table) {
            $table->dropIndex('category_id');
        });

        Schema::table('searches', function (Blueprint $table) {
            $table->dropIndex('keyword');
        });

        Schema::table('notifications_history', function (Blueprint $table) {
            $table->dropIndex('name');
            $table->dropIndex('created_at');
        });
    }
};
