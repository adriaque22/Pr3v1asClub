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
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rater_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('rated_user_id')->constrained('users')->onDelete('cascade');
            $table->integer('score'); // 1 to 5
            $table->text('comment')->nullable();
            $table->timestamps();
        });

        Schema::table('bet_user', function (Blueprint $table) {
            $table->integer('amount')->default(0); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ratings');
        
        Schema::table('bet_user', function (Blueprint $table) {
            $table->dropColumn('amount');
        });
    }
};
