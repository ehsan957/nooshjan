<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cook_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('kitchen_name');
            $table->string('slug')->unique();
            $table->text('bio')->nullable();
            $table->string('logo')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('national_id', 10)->nullable();
            $table->string('sheba', 30)->nullable();
            $table->string('card_number', 19)->nullable();
            $table->string('specialties')->nullable();
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->text('address')->nullable();
            $table->decimal('lat', 10, 6)->nullable();
            $table->decimal('lng', 10, 6)->nullable();
            $table->string('postal_code', 10)->nullable();
            $table->json('delivery_modes')->nullable();
            $table->json('payment_methods')->nullable();
            $table->unsignedInteger('delivery_fee')->default(0);
            $table->unsignedInteger('free_delivery_min')->nullable();
            $table->decimal('delivery_radius_km', 5, 1)->default(5);
            $table->unsignedInteger('min_order')->default(0);
            $table->unsignedSmallInteger('preparation_minutes')->default(45);
            $table->decimal('commission_rate', 5, 2)->nullable();
            $table->boolean('auto_accept')->default(false);
            $table->boolean('is_open')->default(true);
            $table->string('status', 20)->default('pending')->index();
            $table->text('reject_reason')->nullable();
            $table->timestamp('verified_at')->nullable();
            $table->decimal('rating_avg', 3, 2)->default(0);
            $table->unsignedInteger('rating_count')->default(0);
            $table->unsignedInteger('orders_count')->default(0);
            $table->unsignedInteger('followers_count')->default(0);
            $table->timestamps();
        });

        Schema::create('courier_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('vehicle_type', 20)->default('motorcycle');
            $table->string('plate_number', 15)->nullable();
            $table->string('national_id', 10)->nullable();
            $table->string('sheba', 30)->nullable();
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('lat', 10, 6)->nullable();
            $table->decimal('lng', 10, 6)->nullable();
            $table->string('status', 20)->default('pending')->index();
            $table->text('reject_reason')->nullable();
            $table->boolean('is_on_duty')->default(false);
            $table->decimal('rating_avg', 3, 2)->default(0);
            $table->unsignedInteger('rating_count')->default(0);
            $table->unsignedInteger('deliveries_count')->default(0);
            $table->timestamp('last_location_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courier_profiles');
        Schema::dropIfExists('cook_profiles');
    }
};
