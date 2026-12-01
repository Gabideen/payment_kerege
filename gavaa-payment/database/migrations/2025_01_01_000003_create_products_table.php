<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('tour_code')->nullable()->index(); // e.g. TOUR ID: LGK1
            $table->string('title'); // e.g. Orkhon Valley Exploration
            $table->string('tour_url')->nullable(); // External website/tour link
            $table->string('tour_type')->nullable(); // Single selected value: "Joining Tour", "Private Tour"
            $table->string('duration')->nullable(); // e.g. "8 Days / 7 Nights"
            $table->unsignedInteger('days')->nullable(); // e.g. 8
            $table->unsignedInteger('nights')->nullable(); // e.g. 7
            $table->string('image')->nullable();
            $table->text('description')->nullable(); // Tour overview / description
            $table->json('highlights')->nullable(); // List of tour highlights
            $table->json('route')->nullable(); // Route / directions stops
            $table->unsignedInteger('selected_pax')->nullable()->default(1); // Selected number of travelers (e.g. 4)
            $table->decimal('price_per_person', 10, 2)->nullable(); // TOUR PRICE (PER PERSON) - single selected value (e.g. 720.00)
            $table->decimal('total_price', 10, 2)->nullable(); // Total price (e.g. 2880.00 = 720 * 4)
            $table->decimal('deposit_amount', 10, 2)->nullable(); // Reserve Deposit (e.g. 300.00)
            $table->decimal('amount', 10, 2)->default(0); // Charge amount (deposit or total)
            $table->string('price_note')->nullable(); // e.g. "Prices are per person and may vary by travel date..."
            $table->date('start_date')->nullable(); // Booking travel date start
            $table->date('end_date')->nullable(); // Booking travel date end
            $table->boolean('is_active')->default(true);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
