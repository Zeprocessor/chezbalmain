<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Orders are placed in Côte d'Ivoire, where addresses carry no postal code:
     * the checkout never collected one, so the NOT NULL constraint made every
     * order fail. The default country was still Laravel's placeholder too.
     */
    public function up(): void
    {
        Schema::table('shipping_addresses', function (Blueprint $table) {
            $table->string('postal_code')->nullable()->change();
            $table->string('country')->default("Côte d'Ivoire")->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipping_addresses', function (Blueprint $table) {
            $table->string('postal_code')->nullable(false)->change();
            $table->string('country')->default('Morocco')->change();
        });
    }
};
