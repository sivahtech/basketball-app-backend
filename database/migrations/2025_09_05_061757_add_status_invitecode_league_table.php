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
            $table->string('invite_code')->nullable()->after('team_limit');
            $table->enum('status', [
                'pre_draft',
                'drafting',
                'in_season',
                'playoffs',
                'completed',
                'paused',
                'archived',
                'canceled'
            ])->default('pre_draft')->after('invite_code');
            
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leagues', function (Blueprint $table) {
            $table->dropColumn('invite_code');
            $table->dropColumn('status');
        });
    }
};
