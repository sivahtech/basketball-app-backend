<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Models\Permission;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\League;
use App\Models\Team;
use App\Models\Player;
use App\Models\DraftPick;
use App\Models\DraftSession;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DraftController extends Controller
{
    /**
     * Show draft board and handle draft session.
     */
    public function start($leagueId)
    {
        $user = auth()->user();

        $league = League::with(['teams.user', 'draftPicks.team.user'])->findOrFail($leagueId);

        // Generate snake draft order if not already generated
        if ($league->draftPicks()->count() == 0) {
            $this->generateDraftOrder($league);
        }

        $nextPick = $league->draftPicks()
            ->whereNull('player_id')
            ->orderBy('pick_number')
            ->first();

        $picked = $league->draftPicks()
            ->whereNotNull('player_id')
            ->pluck('player_id')
            ->toArray();

        $availablePlayers = Player::whereNotIn('id', $picked)->get();

        // print_r($availablePlayers);
        // die();

        $myTurn = $nextPick && $nextPick->team->user_id === $user->id;

        // ✅ Add this to fix the error
        $draftPicks = $league->draftPicks()->orderBy('pick_number')->get();

        return view('user.draft.board', compact('league', 'nextPick', 'availablePlayers', 'myTurn', 'draftPicks'));
    }

    public function draftfrontend($leagueId)
    {
        $user = auth()->user();

        $league = League::with(['teams.user', 'draftPicks.team.user'])->findOrFail($leagueId);

        $nextPick = $league->draftPicks()
            ->whereNull('player_id')
            ->orderBy('pick_number')
            ->first();

        //$myTurn = $nextPick && $nextPick->team->user_id === $user->id;

        //$players= Player::get();
        $players = Player::whereNotIn('id', function ($query) use ($leagueId) {
            $query->select('player_id')
                    ->from('draft_picks')
                    ->where('league_id', $leagueId);
            })
            ->get();

        $selectedPlayers = Player::join('draft_picks', function ($join) use ($leagueId) {
            $join->on('players.id', '=', 'draft_picks.player_id')
                    ->where('draft_picks.league_id', $leagueId);
        })
        ->select('players.*')      // select only player columns
        ->distinct()               // prevent duplicates if multiple draft_picks exist
        ->orderBy('players.id')    // optional, consistent ordering
        ->get();

        // echo $leagueId;
        // echo "<pre>";
        // print_r($players);
        // die();
        $user_id= Auth::user()->id;

        $memberteam = Team::where('user_id', $user_id)->where('league_id', $leagueId)->first();

        $TotalSelected = DraftPick::where('league_id', $leagueId)->where('team_id', $memberteam->id)->count();

        $league= League::where('id', $leagueId)->first();

        $memberlimit = $league->team_limit;

        $totalTeams = Player::count();

        $allowedTeam = floor($totalTeams / $memberlimit);

        $limitreached="false";

        if($TotalSelected >= $allowedTeam)
        {
           $limitreached="true";
        }


        return view('user.draft.board2', compact('league','players','selectedPlayers', 'limitreached'));
    }

     // Return status (and run auto-pick if expired)
     public function status(Request $request)
     {
        $session = DraftSession::where('league_id', $request->league_id )->first();
       
        $teams =  Team::where('league_id', $request->league_id)->first();
        
        // print_r($teams->user_id);
        // die();

        if(!$teams)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'teams owners not exist'
            ]);
        }

        $leagueId= $request->league_id;

        $available_teams = Player::whereNotIn('id', function ($query) use ($leagueId) {
            $query->select('player_id')
                    ->from('draft_picks')
                    ->where('league_id', $leagueId);
            })
            ->get();

         if(!$session)
         { 
            $now = Carbon::now();
            $ExpireTime = $now->copy()->addSeconds(30);

            $session =  DraftSession::create([
                'league_id' => $request->league_id,
                'current_round' => '1',
                'current_pick_number' => '1',
                'current_user_id' => $teams->user_id,
                'turn_expires_at' => $ExpireTime,
            ]);
         }
 
         // ✅ Check for expired turn
         if ($session->turn_expires_at < Carbon::now()) {
            $pickstatus =  $this->autoPick($session);

            if($pickstatus == false)
            {
                return  response()->json([
                    'status' => 'error',
                    'message' => 'All picks are completed'
                ]);
            }
         }


         $available_teams = Player::whereNotIn('id', function ($query) use ($leagueId) {
            $query->select('player_id')
                    ->from('draft_picks')
                    ->where('league_id', $leagueId);
            })
            ->get();
 
         return response()->json([
            'status' => 'success',
             'current_user_id' => $session->current_user_id,
             'turn_expires_at' => $session->turn_expires_at,
             'now' => Carbon::now()->toDateTimeString(),
             'available_teams'  =>  $available_teams
         ]);
     }
 
     // Manual pick (from user click)
     public function pick(Request $request)
     {
 
         $user_id= Auth::user()->id;

         $memberteam = Team::where('user_id', $user_id)->where('league_id', $request->league_id)->first();
 
         if(!$memberteam)
         {
             return response()->json([
                 'status' => 'error',
                 'message' => 'User is not a valid member of this league.',
             ], 422);
         }
 
         $teams_unavailable = $teams_available = [];
 
         $teams= $request->team_id;
         foreach($teams as $team)
         {
             $draft = DraftPick::where('league_id', $request->league_id)->where('player_id', $team)->first();
 
             if($draft)
             {
                 $teams_unavailable[] = $team;
             }
             else
             {
                 $TotalSelected = DraftPick::where('league_id', $request->league_id)->where('team_id', $memberteam->id)->count();
 
                 $league= League::where('id', $request->league_id)->first();
 
                 $memberlimit = $league->team_limit;
 
                 $totalTeams = Player::count();
 
                 $allowedTeam = floor($totalTeams / $memberlimit);
 
                 if($TotalSelected < $allowedTeam)
                 {
                     $teams_available[]=$team;
                     // Save pick
                     DraftPick::create([
                         'league_id'=>  $request->league_id,
                         'user_id' => $user_id,
                         'team_id' => $memberteam->id,
                         'player_id' => $team,
                         'pick_number' => '1',
                         'picked_at' => Carbon::now(),
                     ]);
                 }
                 else
                 {
                     return response()->json([
                         'status' => 'error',
                         'message' => 'You have reached the maximum limit of members you can pick.',
                         'teams_unavailable' =>  $teams_unavailable,
                         'selected_teams' => $teams_available
                      ]);
                 }
                 
             }
        }

         //return response()->json(['status' => 'success']);
         return response()->json([
            'status' => 'success',
            'teams_unavailable' =>  $teams_unavailable,
            'selected_teams' => $teams_available
         ]);
     }
 
     // Auto-pick if user timed out
     private function autoPick($session)
     {
        
       $team = Team::where('user_id', $session->current_user_id)->where('league_id', $session->league_id)->firstOrFail();
       
       $leagueId = $session->league_id;

       $availablePlayers = Player::whereNotIn('id', function ($query) use ($leagueId) {
                $query->select('player_id')
                        ->from('draft_picks')
                        ->where('league_id', $leagueId);
                })
                ->get();

        //print_r($availablePlayers);
        // die();
        if ($availablePlayers->isEmpty()) return false;

         // ✅ Strategy: random or first
         $playerID = $availablePlayers->random();

         DraftPick::create([
             'league_id' => $session->league_id,
             'team_id' => $team->id,
             'player_id' => $playerID->id,
             'round' => $session->current_round,
             'pick_number' => $session->current_pick_number,
             'picked_at'  => Carbon::now(),
             //'auto_picked' => true,
         ]);
 
        return $this->advanceTurn($session);
        
     }
 
     private function advanceTurn($session)
     {
         $nextUserId = $this->getNextUserId($session->current_user_id, $session->league_id);

        //  print_r($nextUserId);
        //  die();

         if($nextUserId != "")
         {
            // $session = DraftSession::where('league_id', $session->league_id )->first();

            $session->update([
                'current_user_id' => $nextUserId,
                'current_pick_number' => $session->current_pick_number + 1,
                'turn_expires_at' => Carbon::now()->addSeconds(30),
            ]); 

            return true;
         }
         else
         {
            die('User not exist');
         }
 
         
     }
 
    private function getNextUserId($currentUserId, $leagueID)
    {
        // First, filter by league_id, then pluck user_id
        $users = Team::where('league_id', $leagueID)->pluck('user_id')->toArray();
        // print_r($leagueID);
        // print_r($users);
        // print_r('$currentUserId'.$currentUserId);
        
        //die();
        
        // Find the index of the current user
        $index = array_search($currentUserId, $users);

        if ($index === false) {
            return null; // Current user not found
        }
        // print_r($users[($index + 1) % count($users)]);
        // die();
        // Get the next user ID, wrapping around
        return $users[($index + 1) % count($users)];
    }

    public function LeaderBoardbyLeague($league_id)
    {

        $team= Team::join('users', 'teams.user_id', '=', 'users.id')
               ->where('league_id', $league_id)
               ->orderBy('total_scores', 'DESC')->get();

        return view('user.leagues.leader-board', compact('team'));

    }

    public function memberTeamsScores($league_id)
     {

        $user_id= Auth::id();

        $team='';
        
        $team = Team::where('user_id', $user_id)->where('league_id', $league_id)->first();

        if(!$team)
        {
            return redirect()->back()->with(['status' => 'error', 'message' => 'You are not a member of the league.']);
        }

        // print_r($team->id); 
        // return; 
        $teamID = $team->id;

        $perPage   = 10;

        $selectedPlayers = Player::join('draft_picks', function ($join) use ($league_id, $teamID) {
            $join->on('players.id', '=', 'draft_picks.player_id')
                 ->where('draft_picks.league_id', $league_id)
                 ->where('draft_picks.team_id', $teamID);
        })
        ->select('players.*')      // select only player columns
        ->distinct()               // prevent duplicates if multiple draft_picks exist
        ->orderBy('players.id')    // optional, consistent ordering
        ->paginate($perPage);


        $allScoresTeams= $selectedPlayers;

        return view('user.leagues.team-scores', compact('allScoresTeams'));
     } 

}
