<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->uuid('group_id')->index();
            $table->string('number', 24)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('cook_id')->constrained('cook_profiles')->cascadeOnDelete();
            $table->foreignId('courier_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 20)->default('pending')->index();
            $table->string('delivery_mode', 20);
            $table->string('payment_method', 20);
            $table->string('payment_status', 20)->default('unpaid')->index();
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('discount')->default(0);
            $table->unsignedInteger('delivery_fee')->default(0);
            $table->unsignedInteger('total');
            $table->unsignedInteger('commission')->default(0);
            $table->unsignedInteger('cook_payout')->default(0);
            $table->string('coupon_code', 40)->nullable();
            $table->json('address')->nullable();
            $table->string('recipient_name')->nullable();
            $table->string('recipient_mobile', 11)->nullable();
            $table->text('note')->nullable();
            $table->text('cancel_reason')->nullable();
            $table->string('cancelled_by', 20)->nullable();
            $table->date('serve_date');
            $table->dateTime('ready_at')->nullable();
            $table->dateTime('accepted_at')->nullable();
            $table->dateTime('ready_marked_at')->nullable();
            $table->dateTime('courier_assigned_at')->nullable();
            $table->dateTime('delivered_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->dateTime('cancelled_at')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->boolean('is_rated')->default(false);
            $table->boolean('cash_collected')->default(false);
            $table->json('history')->nullable();
            $table->timestamps();

            $table->index(['cook_id', 'status', 'serve_date']);
            $table->index(['courier_id', 'status']);
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('menu_item_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('dish_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('image')->nullable();
            $table->unsignedInteger('price');
            $table->unsignedSmallInteger('qty');
            $table->unsignedInteger('total');
            $table->string('note', 200)->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->uuid('group_id')->nullable()->index();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('payable_type', 40)->default('order_group');
            $table->unsignedBigInteger('payable_id')->nullable();
            $table->unsignedInteger('amount');
            $table->string('driver', 30)->default('sandbox');
            $table->string('status', 20)->default('pending')->index();
            $table->string('token', 64)->unique();
            $table->string('reference', 80)->nullable();
            $table->string('card_pan', 20)->nullable();
            $table->json('raw')->nullable();
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->bigInteger('amount');
            $table->string('type', 30);
            $table->unsignedBigInteger('balance_after');
            $table->string('description')->nullable();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });

        Schema::create('payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cook_id')->constrained('cook_profiles')->cascadeOnDelete();
            $table->unsignedInteger('amount');
            $table->string('status', 20)->default('pending')->index();
            $table->string('method', 20)->default('bank');
            $table->string('sheba', 30)->nullable();
            $table->string('card_number', 19)->nullable();
            $table->unsignedInteger('orders_count')->default(0);
            $table->json('order_ids')->nullable();
            $table->text('note')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payouts');
        Schema::dropIfExists('wallet_transactions');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};
