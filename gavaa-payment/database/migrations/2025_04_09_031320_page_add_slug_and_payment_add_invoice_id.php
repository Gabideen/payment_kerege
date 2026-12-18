<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Restored to keep the repository migration history in sync with the
     * `migrations` table of the live database, which already contains the
     * row "2025_04_09_031320_page_add_slug_and_payment_add_invoice_id"
     * (batch 2) while the file was missing from the repository.
     *
     * The columns it added are already declared by the create migrations
     * (pages.slug / payments.invoice_no), so on a fresh install this
     * migration is a no-op. Every statement is guarded to stay safe both on
     * a fresh database and on the already-migrated live database.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('pages', 'slug')) {
            Schema::table('pages', function (Blueprint $table) {
                $table->string('slug')->nullable();
            });
        }

        if (! Schema::hasColumn('payments', 'invoice_no')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->string('invoice_no')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('pages', 'slug')) {
            Schema::table('pages', function (Blueprint $table) {
                $table->dropColumn('slug');
            });
        }

        if (Schema::hasColumn('payments', 'invoice_no')) {
            Schema::table('payments', function (Blueprint $table) {
                $table->dropColumn('invoice_no');
            });
        }
    }
};
