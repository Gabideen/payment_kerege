<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Brings the live `products` table up to the tour-oriented schema that
     * the application code (App\Models\Product, ProductResource) expects.
     *
     * The create migration 2025_01_01_000003_create_products_table was
     * edited in place after it had already been applied to the live
     * database, so the live table still carries the legacy layout:
     *
     *   id, image, title, description, amount(int), deleted_at, created_at, updated_at
     *
     * This migration adds the missing tour columns, widens `amount` from
     * int to decimal(10,2) and reorders the columns so the resulting table
     * is byte-for-byte identical to a freshly migrated database.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Tour identification and presentation.
            $table->string('tour_code')->nullable()->after('id')->index();
            $table->string('tour_url')->nullable()->after('title');
            $table->string('tour_type')->nullable()->after('tour_url');
            $table->string('duration')->nullable()->after('tour_type');
            $table->unsignedInteger('days')->nullable()->after('duration');
            $table->unsignedInteger('nights')->nullable()->after('days');

            // Move the legacy columns behind the new tour columns.
            $table->string('image')->nullable()->after('nights')->change();
            $table->text('description')->nullable()->after('image')->change();

            $table->json('highlights')->nullable()->after('description');
            $table->json('route')->nullable()->after('highlights');

            // Pricing.
            $table->unsignedInteger('selected_pax')->nullable()->default(1)->after('route');
            $table->decimal('price_per_person', 10, 2)->nullable()->after('selected_pax');
            $table->decimal('total_price', 10, 2)->nullable()->after('price_per_person');
            $table->decimal('deposit_amount', 10, 2)->nullable()->after('total_price');
            $table->decimal('amount', 10, 2)->default(0)->after('deposit_amount')->change();
            $table->string('price_note')->nullable()->after('amount');

            // Booking window and availability.
            $table->date('start_date')->nullable()->after('price_note');
            $table->date('end_date')->nullable()->after('start_date');
            $table->boolean('is_active')->default(true)->after('end_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'tour_code',
                'tour_url',
                'tour_type',
                'duration',
                'days',
                'nights',
                'highlights',
                'route',
                'selected_pax',
                'price_per_person',
                'total_price',
                'deposit_amount',
                'price_note',
                'start_date',
                'end_date',
                'is_active',
            ]);

            $table->integer('amount')->default(0)->change();
        });
    }
};
