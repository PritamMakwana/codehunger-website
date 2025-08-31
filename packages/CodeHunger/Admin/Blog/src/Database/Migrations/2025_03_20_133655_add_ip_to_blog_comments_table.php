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
        Schema::table('blog_comments', function (Blueprint $table) {
            $table->string('ip')->nullable()->after('guest_id');
            $table->string('name')->nullable()->after('ip');
            $table->string('email')->nullable()->after('name');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blog_comments', function (Blueprint $table) {
            $table->dropColumn(['ip', 'name', 'email']);
        });
    }
};
