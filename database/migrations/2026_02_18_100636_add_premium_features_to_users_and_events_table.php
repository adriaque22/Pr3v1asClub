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
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_premium')->default(false);
            $table->timestamp('premium_since')->nullable();
            $table->timestamp('last_monthly_reward_at')->nullable();
        });

        Schema::table('events', function (Blueprint $table) {
            $table->boolean('is_premium_only')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_premium', 'premium_since', 'last_monthly_reward_at']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('is_premium_only');
        });
    }
};
