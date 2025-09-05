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
        Schema::table('product_retur', function (Blueprint $table) {
            $table->string('product_code')->nullable(false)->change(); // Reverting 'name' to string and making it non-nullable

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_retur', function (Blueprint $table) {
            //
        });
    }
};
