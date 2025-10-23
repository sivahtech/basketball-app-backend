<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class AutoAssignedTeams extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'run:auto-assigned-teams';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Auto assigned teams on a members';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        app(\App\Http\Controllers\Api\DraftController::class)->autoPick();
    }
}
