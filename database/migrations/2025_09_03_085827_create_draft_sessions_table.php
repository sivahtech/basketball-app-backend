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
        Schema::create('draft_sessions', function (Blueprint $table) {
            $table->id();
            $table->integer('league_id')->constrained('leagues');
            $table->integer('current_round')->default(1);
            $table->integer('current_pick_number')->default(1);
            $table->foreignId('current_user_id')->constrained('users');
            $table->timestamp('turn_expires_at')->nullable(); // countdown
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('draft_sessions');
    }
};
