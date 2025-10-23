<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class updateTeamsStandings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:update-teams-standings';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        app(\App\Http\Controllers\Api\DraftController::class)->getTeamsNameListKenpom();
    }
}
