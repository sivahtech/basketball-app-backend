<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

use App\Models\User;
use App\Models\Team;
use App\Models\UserFCMTokens;
use App\Helpers\FcmHelper;
use App\Models\Notification;
use Illuminate\Support\Facades\Log;


class SendDraftReminderNotification implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $league;

    public function __construct($league)
    {
        $this->league = $league;
    }

    public function handle()
    {
        Log::info('SendDraftReminderNotification job triggered for league ID: ' . $this->league->id);

        $team = Team::where('league_id' , $this->league->id)->get();
        //$users = $this->league->teams->flatMap(fn($team) => $team->users)->unique('id');

        
        foreach ($team as $user) {
            // Take only the first FCM token (if exists)
            $tokenRecord = UserFCMTokens::where('user_id' , $user->user_id  )->first();
            //$tokenRecord = $user->fcmTokens->first();

            if ($tokenRecord) {
                $fcmToken = $tokenRecord->fcm_token;

                sendFirebaseNotification(
                    $fcmToken,
                    'Draft Reminder',
                    "Your draft starts in 30 minutes!",
                    $user->user_id,
                    'draft_reminder'
                );

                Log::info('Test 5: ', $fcmToken);
            }
        }

    }
}
