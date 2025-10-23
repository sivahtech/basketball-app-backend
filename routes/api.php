<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LeagueController;
use App\Http\Controllers\Api\DraftController;
use App\Http\Controllers\Api\ChatController;

Route::group([
    'middleware' => ['api', 'check_api_token'],
    'prefix' => 'auth'
], function ($router) {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/forgot-password', [AuthController::class, 'sendOtp']);
    Route::post('/reset-password', [AuthController::class, 'reset']);
    Route::post('/verify-otp', [AuthController::class, 'verifyOTP']);
});

Route::group([
    'middleware' => ['api', 'check_api_token'],
], function ($router) {
    Route::post('/save-chat-image', [ChatController::class, 'SaveImage']);
    Route::get('all-pages', [LeagueController::class, 'allpolicy']);
    Route::get('popular-teams', [DraftController::class, 'PopularTeams']);
    Route::get('/all-leagues', [LeagueController::class, 'allLeagues']);
    Route::get('/kenpom-stats-update', [DraftController::class, 'kenpomStatsUpdate']);
});


Route::group(['middleware' => ['auth:sanctum']], function () {

    Route::group([
        'middleware' => ['api'],
        'prefix' => 'auth'
    ], function ($router) {
    Route::post('/logout', [AuthController::class, 'logout']);
    });
    Route::post('/league/create', [LeagueController::class, 'createLeague']);
    Route::post('/league/testnewcreate', [LeagueController::class, 'testnewcreate']);
    Route::post('/leagues/join', [LeagueController::class, 'join']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);
    Route::get('/my-leagues', [LeagueController::class, 'myCreatedLeagues']);
    Route::post('/schedule-draft', [LeagueController::class, 'scheduledraft']);
    Route::post('/update-profile', [AuthController::class, 'update']);
    Route::get('/leagues-joined-by-user', [LeagueController::class, 'LeaguesjoinedbyUser']);
    Route::get('/league-hierarchy', [LeagueController::class, 'getLeagueHierarchy']);
    Route::get('/getNCAATeams', [LeagueController::class, 'getNCAATeams']);
    Route::get('/getTeamsNameList', [LeagueController::class, 'getTeamsNameList']);
    Route::get('/getTeamsNameListkenpom', [LeagueController::class, 'getTeamsNameListkenpom']);
    Route::get('/scores/GamesByDate/{date}', [LeagueController::class, 'scores']);
    Route::get('/PlayersBasic/{teamAbbreviation}', [LeagueController::class, 'PlayersBasic']);
    
    Route::get('/leagues/{id}', [LeagueController::class, 'LeaguesbyID']);
    Route::get('/all-teams', [LeagueController::class, 'allplayers']);
    Route::post('/pick-team', [DraftController::class, 'pick']);
    Route::post('/auto-pick-team', [DraftController::class, 'autoPick']);
    Route::post('/available-team', [DraftController::class, 'availableTeams']);
    Route::post('/selected-team', [DraftController::class, 'selectedTeams']);
    Route::post('/search-team', [DraftController::class, 'searchTeam']);
    Route::post('/profile-image', [AuthController::class, 'updateImage']);
    Route::get('/user-details', [AuthController::class, 'Userdetails']);
    Route::post('leagues-detail-code', [LeagueController::class, 'leaguesdetailbyinviteCode']); 
    Route::post('member-teams-scores', [DraftController::class, 'memberTeamsScores']); 
    Route::get('members-league-ranking', [DraftController::class, 'memberLeagueRanking']); 
    Route::post('leader-board-by-league', [DraftController::class, 'LeaderBoardbyLeague']); 
    Route::post('add-drop-teams', [LeagueController::class, 'addDropTeams']); 
    Route::post('count-change', [LeagueController::class, 'checkTeamChanges']); 
    Route::post('drop-teams', [LeagueController::class, 'DropTeams']); 
    
    Route::post('leave-league', [LeagueController::class, 'LeaveLeague']); 
    Route::post('/save-fcm-token', [AuthController::class, 'saveFCMToken']);
    Route::get('/get-notifications', [AuthController::class, 'getnotifications']);
    Route::post('/update-notifications', [AuthController::class, 'updateNotifications']);
    Route::post('/send-notifications', [AuthController::class, 'notifications']);
    Route::post('/delete-league', [LeagueController::class, 'DeleteLeague']);
    Route::post('members-league-kenpom-ranking', [DraftController::class, 'LeaderBoardbyKenpomRanking']); 
    Route::post('members-league-kenpom-rating', [DraftController::class, 'LeaderBoardbyKenpomRating']); 
});

Route::post('/test-api', function (Request $request) {
    return response()->json([
        'status' => 'success',
        'message' => 'POST request received!',
        'data' => $request->all()
    ]);
});


