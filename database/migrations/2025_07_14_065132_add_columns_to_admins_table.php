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
        Schema::table('admins', function (Blueprint $table) {
            $table->timestamp('email_verified_at')->nullable()->after('email');
            $table->rememberToken()->nullable();
            $table->text('profile_pic')->nullable()->after('email');
            $table->string('otp')->nullable()->after('email');
            $table->timestamp('otp_expiration')->nullable()->after('otp');
            $table->string('phone_number', 20)->nullable()->after('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn([
                'email_verified_at',
                'remember_token',
                'profile_pic',
                'otp',
                'otp_expiration',
                'phone_number'
            ]);
        });
    }
};
