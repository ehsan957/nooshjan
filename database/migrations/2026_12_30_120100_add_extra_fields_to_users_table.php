<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('mobile', 11)->nullable()->unique()->after('id');
            $table->string('email')->nullable()->change();
            $table->string('status', 20)->default('active')->index();
            $table->string('avatar')->nullable();
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedBigInteger('wallet_balance')->default(0);
            $table->unsignedInteger('loyalty_points')->default(0);
            $table->json('notification_prefs')->nullable();
            $table->timestamp('last_active_at')->nullable();
            $table->timestamp('mobile_verified_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
            $table->dropConstrainedForeignId('city_id');
            $table->dropColumn([
                'mobile', 'status', 'avatar', 'wallet_balance', 'loyalty_points',
                'notification_prefs', 'last_active_at', 'mobile_verified_at',
            ]);
        });
    }
};
