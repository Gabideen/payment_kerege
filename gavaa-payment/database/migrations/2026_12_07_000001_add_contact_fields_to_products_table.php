<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('is_active');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('email')->nullable()->after('last_name');
            $table->string('phone')->nullable()->after('email');
            $table->foreignId('country_id')->nullable()->after('phone')->constrained()->nullOnDelete();
            $table->text('order_note')->nullable()->after('country_id');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['country_id']);
            $table->dropColumn([
                'first_name',
                'last_name',
                'email',
                'phone',
                'country_id',
                'order_note',
            ]);
        });
    }
};
