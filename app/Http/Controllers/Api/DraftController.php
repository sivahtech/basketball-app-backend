<?php

namespace App\Http\Controllers\Api;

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
use App\Jobs\SendDraftReminderNotification;
use Illuminate\Support\Facades\Http;

class DraftController extends Controller
{
 
     // Manual pick (from user click)
     public function pick(Request $request)
     {

        try {
            $request->validate([
                'league_id' => 'required',
                'team_id'   => 'required|array|min:1',
            ]);
        } catch (ValidationException $e) {

            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $league= League::where('id', $request->league_id)->first();
        
        $now = Carbon::now();
        $nextYearJan1 = Carbon::createFromDate($now->year + 1, 1, 1);

        if ($now->gte($league->draft_datetime) && $now->gte($nextYearJan1)) {
            return response()->json([
                'error' => 'You cannot pick the team after the deadline of jan 1.'
            ], 403);
        }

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
                     ],422);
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
     public function autoPick(Request $request)
     {
        $now = Carbon::now();
        $endOfYear = Carbon::create($now->year, 12, 31, 23, 59, 59); // Dec 31, 23:59:59
        $nextYearJan1 = Carbon::create($now->year + 1, 1, 1, 0, 0, 0); // Jan 1, 00:00:00

        if ($now->gte($endOfYear) || $now->gte($nextYearJan1)) {

            $allteams = Team::all();

            foreach($allteams as $memberteam)
            {
                $league_id= $request->league_id;
            
                $availablePlayers = Player::whereNotIn('id', function ($query) use ($league_id) {
                                    $query->select('player_id')
                                            ->from('draft_picks')
                                            ->where('league_id', $league_id);
                                    })
                                    ->get();
            
                if($availablePlayers->isEmpty())
                {
                    continue;
                }
            
                $TotalSelected = DraftPick::where('league_id', $memberteam->league_id)->where('team_id', $memberteam->id)->count();
            
                $league= League::where('id', $memberteam->league_id)->first();
            
                $memberlimit = $league->team_limit;
            
                $totalTeams = Player::count();
            
                $allowedTeam = floor($totalTeams / $memberlimit);
            
                if($TotalSelected < $allowedTeam)
                {
                    $pickleft = $allowedTeam - $TotalSelected; 
            
                    for($i = 0; $i < $pickleft; $i++)
                    {
                        $playerID = $availablePlayers->random();
            
                        DraftPick::create([
                            'league_id'=>  $memberteam->league_id,
                            'team_id' => $memberteam->id,
                            'player_id' => $playerID->id,
                            'pick_number' => '1',
                            'picked_at' => Carbon::now(),
                        ]);
                    }
                }
            
            }
            return response()->json([
                'status' => 'success',
                'message' => 'Auto Draft picked successfully'
             ]);
        }
        else
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Script will run on jan 1'
             ]);
        }
 
         
        
     }

     public function availableTeams(Request $request)
     {
         try {
             $request->validate([
                 'league_id' => 'required',
             ]);
         } catch (ValidationException $e) {
             $allErrors = implode(',', Arr::flatten($e->errors()));
     
             return response()->json([
                 'status'  => 'error',
                 'message' => $allErrors
             ], 422);
         }
     
         $league_id = $request->league_id;
         $perPage = $request->get('per_page', 10);

         $availablePlayers = Player::leftJoin('draft_picks', function ($join) use ($league_id) {
            $join->on('players.id', '=', 'draft_picks.player_id')
                 ->where('draft_picks.league_id', $league_id);
        })
        ->whereNull('draft_picks.player_id')
        ->select('players.*')      // important: select only players columns
        ->distinct()               // ensure uniqueness like whereNotIn
        ->orderBy('players.id')    // same order as whereIn
        ->paginate($perPage);
    
     
         return response()->json([
             'status' => 'success',
             'teams'  => $availablePlayers->items(),
             'meta'   => [
                'current_page' => $availablePlayers->currentPage(),
                'per_page'     => $availablePlayers->perPage(),
                'total'        => $availablePlayers->total(),
                'last_page'    => $availablePlayers->lastPage(),
            ]
         ]);
     }
     

    public function selectedTeams(Request $request)
     {
        try {
            $request->validate([
                'league_id' => 'required',
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }
        
        $league_id = $request->league_id;
        $perPage   = $request->get('per_page', 10);

        $selectedPlayers = Player::join('draft_picks', function ($join) use ($league_id) {
            $join->on('players.id', '=', 'draft_picks.player_id')
                 ->where('draft_picks.league_id', $league_id);
        })
        ->select('players.*')      // select only player columns
        ->distinct()               // prevent duplicates if multiple draft_picks exist
        ->orderBy('players.id')    // optional, consistent ordering
        ->paginate($perPage);
    

        return response()->json([
            'status' => 'success',
            'teams'  => $selectedPlayers->items(),
            'meta'   => [
                'current_page' => $selectedPlayers->currentPage(),
                'per_page'     => $selectedPlayers->perPage(),
                'total'        => $selectedPlayers->total(),
                'last_page'    => $selectedPlayers->lastPage(),
            ]
        ]);    


     }

     public function memberTeamsScores(Request $request)
     {
        try {
            $request->validate([
                'league_id' => 'required',
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $user_id= Auth::id();

        $team='';
        
        $team = Team::where('user_id', $user_id)->where('league_id', $request->league_id)->first();

        if(!$team)
        {
            return response()->json([
                'message' => 'Validation failed.',
                'errors' => 'User is not a valid member of this league.',
            ], 422);
        }

        // print_r($team->id); 
        // return; 
        $teamID = $team->id;

        $league_id = $request->league_id;

        $selectedPlayers = Player::join('draft_picks', function ($join) use ($league_id, $teamID) {
            $join->on('players.id', '=', 'draft_picks.player_id')
                 ->where('draft_picks.league_id', $league_id)
                 ->where('draft_picks.team_id', $teamID);
        })
        ->select('players.*')      // select only player columns
        ->distinct()               // prevent duplicates if multiple draft_picks exist
        ->orderByRaw('CAST(players.win AS UNSIGNED) DESC') // cast to number
        ->get();
    

        return response()->json([
            'status' => 'success',
            'teams'  => $selectedPlayers
        ]);    


     }   

    public function kenpomStatsUpdate(Request $request)
    {
        $APIKEY= env('KENPOM_API_KEY');

        $currentYear = date("Y");

        $url = "https://kenpom.com/api.php?endpoint=ratings&y=".$currentYear;

        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer {$APIKEY}",   // ✅ Add Bearer token here
                "Accept: application/json",          // (optional) tell API we want JSON
            ],
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            $error_msg = curl_error($ch);
            curl_close($ch);
            return response()->json([
                'error' => 'cURL Error',
                'message' => $error_msg,
            ], 500);
        }

        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            return response()->json([
                'error' => 'KenPom API Error',
                'status' => $httpCode,
                'message' => $response,
            ], $httpCode);
        }

        $kenpomTeams = json_decode($response, true);

        // Loop through players
        $players = Player::all();

        foreach ($players as $player) {
            // Try to find a team in KenPom data that matches player->name
            $team = collect($kenpomTeams)->firstWhere('TeamName', $player->name);

            if ($team) {
                $player->kenpom_rating = $team['AdjEM'];
                $player->kenpom_rank = $team['RankAdjEM'];
                $player->save();
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Players updated with KenPom ratings and rankings',
        ]);
        
    }

    public function LeaderBoardbyKenpomRanking(Request $request)
    {
        try {
            $request->validate([
                'league_id' => 'required',
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $team = Team::join('draft_picks', 'draft_picks.team_id', '=', 'teams.id')
                ->join('users', 'users.id', '=', 'teams.user_id')
                ->join('players', 'players.id', '=', 'draft_picks.player_id')
                ->select(
                    'users.id as user_id', 
                    'users.name', 
                    'users.image', 
                    'players.kenpom_rank', 
                    'players.name as player_name'
                )
                ->where('teams.league_id', $request->league_id)
                ->orderBy('players.kenpom_rank', 'asc')
                ->get()
                ->unique('user_id')   // keep only one entry per user
                ->values()
                ->map(function ($team) {
                    return [
                        'user_id' => $team->user_id,
                        'name' => $team->name,
                        'image' => $team->image ? asset($team->image) : null, // convert to asset URL
                        'kenpom_rank' => $team->kenpom_rank,
                    ];
                });
            
        return response()->json([
            'status' => 'success',
            'message' => 'Leader board of kenpom ranking fetched successfully',
            'leader' =>  $team
        ]);

    }

    public function LeaderBoardbyKenpomRating(Request $request)
    {
        try {
            $request->validate([
                'league_id' => 'required',
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $team = Team::join('draft_picks', 'draft_picks.team_id', '=', 'teams.id')
                ->join('users', 'users.id', '=', 'teams.user_id')
                ->join('players', 'players.id', '=', 'draft_picks.player_id')
                ->select(
                    'users.id as user_id', 
                    'users.name', 
                    'users.image', 
                    'players.kenpom_rating', 
                    'players.name as player_name'
                )
                ->where('teams.league_id', $request->league_id)
                ->orderBy('players.kenpom_rating', 'asc')
                ->get()
                ->unique('user_id')   // keep only one entry per user
                ->values()
                ->map(function ($team) {
                    return [
                        'user_id' => $team->user_id,
                        'name' => $team->name,
                        'image' => $team->image ? asset($team->image) : null, // convert to asset URL
                        'kenpom_rating' => $team->kenpom_rating,
                    ];
                });
            
        return response()->json([
            'status' => 'success',
            'message' => 'Leader board of kenpom rating fetched successfully',
            'leader' =>  $team
        ]);

    }

    public function searchTeam(Request $request)
    {
        try {
            $request->validate([
                'league_id' => 'required',
                'query' => 'required|string', // text search input
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $league_id = $request->league_id;

        $query = $request->input('query');

        $availablePlayers = Player::where('name', 'LIKE', $query . '%')->whereNotIn('id', function ($query) use ($league_id) {
            $query->select('player_id')
                    ->from('draft_picks')
                    ->where('league_id', $league_id);
            })
            ->get();

        return response()->json([
            'success' => true,
            'teams' => $availablePlayers
        ]);
    } 

    public function memberLeagueRanking()
    {
        $teams = Team::get();

        if($teams)
        {
            foreach($teams as $team)
            {
                $teamID = $team->id;

                $league_id = $team->league_id;
                $totalScore = Player::join('draft_picks', function ($join) use ($league_id, $teamID) {
                    $join->on('players.id', '=', 'draft_picks.player_id')
                         ->where('draft_picks.league_id', $league_id)
                         ->where('draft_picks.team_id', $teamID);
                })
                ->distinct()
                ->sum('players.win'); 

                Team::where('id', $teamID)      // add your condition here
                ->update([
                    'total_scores' => $totalScore,
                    'updated_at'   => Carbon::now()
                ]);
            }

        }

        return response()->json([
            'status' => 'success',
            'message' => 'Scores added'
        ]);    
    } 

    public function LeaderBoardbyLeague(Request $request)
    {
        try {
            $request->validate([
                'league_id' => 'required',
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $team = Team::with('user')
                ->where('league_id', $request->league_id)
                ->get()
                ->map(function ($team) {
                    return [
                        'user_id' => $team->user_id,
                        'name' => $team->user->name,
                        'image' => $team->user->image ? asset($team->user->image) : null, // accessor will work
                        'total_scores' => $team->total_scores,
                    ];
                })
                ->sortByDesc('total_scores')
                ->values();


        return response()->json([
            'status' => 'success',
            'message' => 'Leader board fetched successfully',
            'leader' =>  $team
        ]);

    }

    public function PopularTeams(Request $request)
    { 

        $perPage   = $request->get('per_page', 10);

        $allpopularPlayers = Player::orderByRaw("
            CASE WHEN position IS NULL THEN 1 ELSE 0 END ASC, 
            CAST(position AS UNSIGNED) ASC
        ")->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'message' => 'Popular team fetched successfully',
            'teams'  => $allpopularPlayers->items(),
             'meta'   => [
                'current_page' => $allpopularPlayers->currentPage(),
                'per_page'     => $allpopularPlayers->perPage(),
                'total'        => $allpopularPlayers->total(),
                'last_page'    => $allpopularPlayers->lastPage(),
            ]
        ]);

    }

}
