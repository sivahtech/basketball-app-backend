<?php
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\League;
use App\Models\Team;
use App\Models\Game;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Player;
use App\Models\Policy;
use Carbon\Carbon;
use DB;

class LeagueController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $leagues = League::withCount('teams')
            ->with(['users', 'draftPicks.player', 'draftPicks.team.user']) // Needed for picks
            ->latest()
            ->get()
            ->map(function ($league) use ($userId) {
                // Check if current user has a team in the league
                $userTeam = $league->teams->firstWhere('user_id', $userId);

                // Get this user's picks if in the league
                $league->myPicks = $league->draftPicks
                    ->where('team.user_id', $userId)
                    ->whereNotNull('player');

                return $league;
            });

        return view('user.leagues.index', compact('leagues'));
    }

    public function myCreatedLeagues()
    {
        $leagues = \App\Models\League::where('created_by', auth()->id())
                    ->withCount('teams')
                    ->latest()
                    ->get();

        return view('user.leagues.created', compact('leagues'));
    }
    public function createForm()
    {
        $max_teams = Player::count();
        $team_sizes = [4,8, 10, 12, 16];

        return view('user.leagues.create', compact('max_teams','team_sizes'));
    }

    public function create(Request $request)
    {
        $request->validate([
                'name'       => 'required|string|max:255|min:3',
                'team_limit' => 'required|in:8,10,12',
                'league_type' => 'required|string|min:1|max:255',
                'scoring_type' => 'required|string|min:1|max:255',
                'draft_datetime' => 'required',
                'league_logo'    => 'required',
                'draft_type'      => 'required'
        ]);

        $imageUrl='';

        if($request->league_logo)
        {
            $file = $request->file('league_logo');

            // Generate unique filename
            $filename = time() . '_' . $file->getClientOriginalName();
    
            // Store in storage/app/public/users
            $file->storeAs('leagues', $filename, 'public');
    
            // Get public URL
            $imageUrl = 'storage/leagues/' . $filename;
        }


        $league = League::create([
            'name' => $request->name,
            'team_limit' => $request->team_limit,
            'leagues_type' => $request->league_type,
            'scoring_types' => $request->scoring_type,
            'draft_datetime' => $request->draft_datetime, 
            'image' => $imageUrl,
            'draft_type' => $request->draft_type,
            'created_by' => Auth::id(),
        ]);

        $league->users()->attach(Auth::id(), ['draft_order' => 1]);

        Team::create([
            'league_id' => $league->id,
            'user_id' => Auth::id(),
            'name' => Auth::user()->name . "'s Team",
        ]);

        return redirect()->route('user.leagues.index')->with('success', 'League created.');
        
    }

    public function join($id)
    {
        $league = League::findOrFail($id);

        if ($league->users()->count() >= $league->team_limit) {
            return back()->with('error', 'League is full.');
        }

        if ($league->users()->where('user_id', Auth::id())->exists()) {
            return back()->with('error', 'Already joined.');
        }

        $nextOrder = $league->users()->count() + 1;

        $league->users()->attach(Auth::id(), ['draft_order' => $nextOrder]);

        Team::create([
            'league_id' => $league->id,
            'user_id' => Auth::id(),
            'name' => Auth::user()->name . "'s Team",
        ]);

        return back()->with('success', 'Joined league successfully.');
    }

    public function show($id)
    {
        $league = League::with(['users', 'teams'])->findOrFail($id);
        return view('user.leagues.show', compact('league'));
    }
    
    public function standings()
    {
        //dd('hlo');
        $games = Game::where('status', 'final')->get();

        $standings = [];

        foreach ($games as $game) {
            $homeTeamName = $game->homeTeam->name ?? 'Unknown';
            $awayTeamName = $game->awayTeam->name ?? 'Unknown';

            if (!isset($standings[$homeTeamName])) {
                $standings[$homeTeamName] = ['wins' => 0, 'losses' => 0];
            }
            if (!isset($standings[$awayTeamName])) {
                $standings[$awayTeamName] = ['wins' => 0, 'losses' => 0];
            }

            if ($game->home_score > $game->away_score) {
                $standings[$homeTeamName]['wins']++;
                $standings[$awayTeamName]['losses']++;
            } else {
                $standings[$awayTeamName]['wins']++;
                $standings[$homeTeamName]['losses']++;
            }
        }

        $standings = collect($standings)->sortByDesc('wins');

        return view('user.leagues.standings', ['standings' => $standings]);
    }

    public function destroyLeague($leagueID)
    {
        DB::table('league_user')->where('league_id', $leagueID)->delete();
        Team::where('league_id', $leagueID)->delete();

        $league = League::findOrFail($leagueID);
        $league->delete();  


        return redirect()->route('user.leagues.index', $leagueID)->with('success', 'League has been deleted successfully.');
    
    }
}
