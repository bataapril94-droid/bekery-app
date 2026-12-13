<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bakery_orders', function (Blueprint $table) {
            $table->unsignedSmallInteger('quantity')->default(1)->after('cake_product_id');
        });

        Schema::table('customizations', function (Blueprint $table) {
            $table->text('special_instructions')->nullable()->after('add_on_decorations');
        });

        Schema::table('order_payments', function (Blueprint $table) {
            $table->string('payment_status')->default('pending')->after('payment_method');
            $table->string('payment_reference', 100)->nullable()->after('payment_status');
        });
    }

    public function down(): void
    {
        Schema::table('order_payments', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'payment_reference']);
        });

        Schema::table('customizations', function (Blueprint $table) {
            $table->dropColumn('special_instructions');
        });

        Schema::table('bakery_orders', function (Blueprint $table) {
            $table->dropColumn('quantity');
        });
    }
};
