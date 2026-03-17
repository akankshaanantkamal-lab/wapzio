<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pending_users', function (Blueprint $table) {
            $table->id();
            $table->string('ak_name');
            $table->string('ak_email')->unique();
            $table->string('ak_phone')->unique();
            $table->string('ak_password');
            $table->string('ak_name_company');
            $table->string('ak_country_code')->nullable();
            $table->boolean('ak_is_optin')->default(0);
            $table->string('ak_email_verification_token')->nullable();
            $table->timestamp('ak_token_expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pending_users');
    }
};