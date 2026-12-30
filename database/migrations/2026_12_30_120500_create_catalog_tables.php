<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('icon')->nullable();
            $table->unsignedSmallInteger('sort')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('dishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cook_id')->constrained('cook_profiles')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->text('ingredients')->nullable();
            $table->json('allergens')->nullable();
            $table->json('dietary')->nullable();
            $table->unsignedTinyInteger('spice_level')->default(0);
            $table->json('images')->nullable();
            $table->unsignedInteger('price')->default(0);
            $table->unsignedInteger('calories')->nullable();
            $table->unsignedSmallInteger('prep_minutes')->nullable();
            $table->string('serving_desc')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('status', 20)->default('pending')->index();
            $table->text('reject_reason')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->unsignedInteger('sales_count')->default(0);
            $table->decimal('rating_avg', 3, 2)->default(0);
            $table->unsignedInteger('rating_count')->default(0);
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->unique(['cook_id', 'slug']);
            $table->index(['status', 'is_active']);
        });

        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('favorable_type', 40);
            $table->unsignedBigInteger('favorable_id');
            $table->timestamps();

            $table->unique(['user_id', 'favorable_type', 'favorable_id']);
            $table->index(['favorable_type', 'favorable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
        Schema::dropIfExists('dishes');
        Schema::dropIfExists('categories');
    }
};
