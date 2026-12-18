<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('content');
            $table->softDeletes();
            $table->timestamps();
            // Added later on the live database by
            // 2025_04_09_031320_page_add_slug_and_payment_add_invoice_id,
            // so it is declared last to keep a fresh install column-identical.
            $table->string('slug')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
