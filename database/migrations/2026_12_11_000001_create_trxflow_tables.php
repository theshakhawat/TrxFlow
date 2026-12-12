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
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->unsignedInteger('monthly_trx_limit')->nullable();
            $table->unsignedInteger('max_devices');
            $table->decimal('price', 10, 2);
            $table->timestamps();
        });

        Schema::create('merchants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained();
            $table->string('name');
            $table->string('status')->default('active');
            $table->string('api_key')->unique();
            $table->text('secret_key');
            $table->timestamp('subscription_renews_at')->nullable();
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('merchant_id')->nullable()->after('id')->constrained()->cascadeOnDelete();
            $table->string('role')->default('owner')->after('merchant_id');
        });

        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();
            $table->string('gateway');
            $table->string('number', 20);
            $table->string('label')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['merchant_id', 'gateway', 'number']);
        });

        Schema::create('devices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('token_hash', 64)->unique();
            $table->string('app_version')->nullable();
            $table->unsignedTinyInteger('battery_level')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamp('paired_at');
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
        });

        Schema::create('pairing_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();
            $table->string('token_hash', 64)->unique();
            $table->timestamp('expires_at');
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();
            $table->uuid('uuid')->unique();
            $table->string('order_id');
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('BDT');
            $table->string('status')->default('pending')->index();
            $table->string('submitted_trx_id')->nullable();
            $table->unsignedTinyInteger('failed_attempts')->default(0);
            $table->string('webhook_url');
            $table->string('redirect_url');
            $table->json('metadata')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('approval_note')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expires_at');
            $table->timestamps();

            $table->unique(['merchant_id', 'order_id']);
            $table->index(['merchant_id', 'submitted_trx_id']);
        });

        Schema::create('sms_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('device_id')->nullable()->constrained()->nullOnDelete();
            $table->string('sender');
            $table->text('raw_message');
            $table->timestamp('received_at');
            $table->string('gateway')->nullable();
            $table->string('parse_status');
            $table->decimal('amount', 12, 2)->nullable();
            $table->string('customer_number', 20)->nullable();
            $table->string('trx_id')->nullable();
            $table->boolean('is_used')->default(false);
            $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->unique(['merchant_id', 'trx_id']);
            $table->index(['merchant_id', 'received_at']);
        });

        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('sms_message_id')->nullable()->after('submitted_trx_id')->constrained()->nullOnDelete();
        });

        Schema::create('webhook_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('merchant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_id')->constrained()->cascadeOnDelete();
            $table->string('event');
            $table->string('url');
            $table->json('payload');
            $table->string('signature');
            $table->unsignedTinyInteger('attempt');
            $table->unsignedSmallInteger('response_status')->nullable();
            $table->text('response_body')->nullable();
            $table->string('error')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();

            $table->index(['merchant_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('webhook_deliveries');
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('sms_message_id');
        });
        Schema::dropIfExists('sms_messages');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('pairing_tokens');
        Schema::dropIfExists('devices');
        Schema::dropIfExists('wallets');
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('merchant_id');
            $table->dropColumn('role');
        });
        Schema::dropIfExists('merchants');
        Schema::dropIfExists('plans');
    }
};
