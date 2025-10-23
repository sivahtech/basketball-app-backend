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
        Schema::table('players', function (Blueprint $table) {
            $table->string('logo')->nullable()->after('position');
            $table->string('win')->nullable()->after('name')->default('0');
            $table->string('lose')->nullable()->after('win')->default('0');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('players', function (Blueprint $table) {
            $table->dropColumn('logo');
            $table->dropColumn('win');
            $table->dropColumn('lose');
        });
    }
};
