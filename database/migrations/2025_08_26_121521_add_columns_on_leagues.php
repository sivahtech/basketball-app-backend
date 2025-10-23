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
        Schema::table('leagues', function (Blueprint $table) {
            $table->string('leagues_type')->nullable()->after('name');  // type of league (e.g., D-I, D-II, Fantasy)
            $table->string('scoring_types')->nullable()->after('leagues_type'); // type of scoring (e.g., Standard, KenPom, Points)
        });
    }

    public function down(): void
    {
        Schema::table('leagues', function (Blueprint $table) {
            $table->dropColumn('leagues_type');
            $table->dropColumn('scoring_types');
        });
    }
};
