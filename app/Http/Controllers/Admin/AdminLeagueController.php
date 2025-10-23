<?php
namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\League;
use App\Models\Team;
use App\Models\Game;
use Illuminate\Support\Facades\Auth;

class AdminLeagueController extends Controller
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

            return view('admin.leagues.index', compact('leagues'));
    }

    public function teams(Request $request)
    { 
        $league = League::with(['teams' => function($query) use ($request) {
            // Get the league first to access created_by
            $league = League::findOrFail($request->id);
            
            // Exclude teams where user_id matches league's created_by
            $query->where('user_id', '!=', $league->created_by);
        }])->findOrFail($request->id);

        return view('admin.teams.index', compact('league'));
    }

    public function destroyTeams($id, $leagueID)
    {
        $team = Team::findOrFail($id);

        $user_id = $team->user_id;
        $team->delete();  

        $league = League::findOrFail($leagueID);
        $league->users()->detach($user_id);

        return redirect()->route('admin.leagues.teams', $leagueID)->with('success', 'Team member has been deleted successfully.');
    
    }

    public function myCreatedLeagues()
    {
        $leagues = \App\Models\League::where('created_by', auth()->id())
                    ->withCount('teams')
                    ->latest()
                    ->get();

        return view('admin.leagues.created', compact('leagues'));
    }
    public function createForm()
    {
        return view('admin.leagues.create');
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'team_limit' => 'required|in:8,10,12',
        ]);

        $league = League::create([
            'name' => $request->name,
            'team_limit' => $request->team_limit,
            'created_by' => Auth::id(),
        ]);

        $league->users()->attach(Auth::id(), ['draft_order' => 1]);

        Team::create([
            'league_id' => $league->id,
            'user_id' => Auth::id(),
            'name' => Auth::user()->name . "'s Team",
        ]);

        return redirect()->route('admin.leagues.index')->with('success', 'League created.');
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
        return view('admin.leagues.show', compact('league'));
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

        return view('admin.leagues.standings', ['standings' => $standings]);
    }
}
