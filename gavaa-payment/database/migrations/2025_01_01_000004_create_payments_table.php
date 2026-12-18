<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained();
            $table->string('status');
            $table->string('amount');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('company_name')->nullable();
            $table->foreignId('country_id')->constrained();
            $table->string('street_address');
            $table->string('town_city');
            $table->string('state')->nullable();
            $table->string('zipcode');
            $table->string('phone');
            $table->string('email');
            $table->text('order_note')->nullable();
            $table->softDeletes();
            $table->timestamps();
            // Added later on the live database by
            // 2025_04_09_031320_page_add_slug_and_payment_add_invoice_id,
            // so it is declared last to keep a fresh install column-identical.
            $table->string('invoice_no')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
