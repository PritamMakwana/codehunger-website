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
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['slug']);

            $table->string('name')->nullable()->change();
            $table->string('slug')->nullable()->change();
            $table->text('description')->nullable()->change();
            $table->string('thumbnail')->nullable()->change();
            $table->decimal('price', 8, 2)->nullable()->change();
            $table->string('demo_link')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('slug')->unique()->change();

            $table->string('name')->nullable(false)->change();
            $table->string('slug')->nullable(false)->change();
            $table->text('description')->nullable(false)->change();
            $table->string('thumbnail')->nullable(false)->change();
            $table->decimal('price', 8, 2)->nullable(false)->change();
            $table->string('demo_link')->nullable(false)->change();
        });
    }
};
