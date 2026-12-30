<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // A "menu item" is a cook offering N portions of a dish on a given day within a ready window.
        Schema::create('menu_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cook_id')->constrained('cook_profiles')->cascadeOnDelete();
            $table->foreignId('dish_id')->constrained()->cascadeOnDelete();
            $table->date('serve_date')->index();
            $table->time('ready_from');
            $table->time('ready_until');
            $table->unsignedSmallInteger('portions_total');
            $table->unsignedSmallInteger('portions_sold')->default(0);
            $table->unsignedInteger('price');
            $table->string('photo')->nullable();
            $table->string('note')->nullable();
            $table->string('status', 20)->default('available')->index();
            $table->boolean('is_recurring')->default(false);
            $table->json('repeat_days')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();

            $table->index(['cook_id', 'serve_date']);
            $table->index(['status', 'serve_date']);
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('session_id', 64)->nullable()->index();
            $table->foreignId('menu_item_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('qty')->default(1);
            $table->string('note', 200)->nullable();
            $table->timestamps();

            $table->index(['user_id']);
            $table->index(['session_id', 'menu_item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('menu_items');
    }
};
