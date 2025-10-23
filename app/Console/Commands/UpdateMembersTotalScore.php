<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class UpdateMembersTotalScore extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:update-members-total-score';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update members total score';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        app(\App\Http\Controllers\Api\DraftController::class)->memberLeagueRanking();
    }
}
