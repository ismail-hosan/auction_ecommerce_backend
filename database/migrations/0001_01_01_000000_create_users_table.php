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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name', 250);
            $table->string('email')->unique();
            $table->string('avatar')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('stripe_customer_id')->nullable();
            $table->string('card_last')->nullable();
            $table->string('last_bid_payment_intent')->nullable();
            $table->text('otp')->nullable();
            $table->timestamp('otp_created_at')->nullable();
            $table->text('otp_token')->nullable();
            $table->string('lat', 25)->nullable();
            $table->string('lng', 25)->nullable();

            // Additional Information
            $table->string('country', 250)->nullable();
            $table->string('city', 250)->nullable();
            $table->string('address', 250)->nullable();
            $table->string('phone', 15)->nullable();

            // For Seller (Stripe Account)
            $table->string('stripe_account_id')->nullable();
            $table->boolean('onboard_complete')->default(0);

            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->boolean('is_admin')->default(0);
            $table->enum('type', ['buyer', 'seller'])->default('buyer');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
