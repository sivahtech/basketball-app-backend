<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use App\Models\League;
use App\Models\Team;
use App\Models\Player;
use App\Models\User;
use Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Support\Arr;
use App\Models\Policy;
use App\Models\Notification;
use App\Jobs\SendDraftReminderNotification;
use App\Models\DraftPick;
use App\Models\UserTeamChange;
use DB;

class LeagueController extends Controller
{
    public function getLeagueHierarchy()
    {
        $APIKEY= env('SPORTSDATA_API_KEY');
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.sportsdata.io/v3/cbb/scores/json/LeagueHierarchy?key='.$APIKEY);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);
        curl_close($ch);

        return response()->json(json_decode($response, true));
    }

    public function getNCAATeams()
    {
        $apiKey = env('SPORTSDATA_API_KEY');
        $response = Http::get('https://api.sportsdata.io/v3/cbb/scores/json/Teams', [
            'key' => $apiKey
        ]);
        return response()->json($response->json());
    }



    public function getTeamsNameListKenpom()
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

        // Array of school names to filter
        $allowedSchools = [
            "Houston", "Duke", "Michigan", "Purdue", "Florida", "BYU", "Illinois",
            "St. John's", "UCLA", "Connecticut", "Louisville", "Arizona", "Tennessee",
            "Kentucky", "Iowa St.", "Arkansas", "Kansas", "North Carolina", "Ohio St.",
            "Alabama", "Vanderbilt", "Michigan St.", "Creighton", "Gonzaga", "USC",
            "Auburn", "Texas Tech", "Missouri", "Wisconsin", "Oregon", "Oklahoma",
            "Cincinnati", "Georgia", "Baylor", "Virginia", "Texas", "Texas A&M",
            "Iowa", "N.C. State", "Mississippi St.", "Maryland", "Indiana", "Mississippi",
            "Nebraska", "San Diego St.", "SMU", "Oklahoma St.", "Washington", "Boise St.",
            "Villanova", "VCU", "Clemson", "Marquette", "Saint Mary's", "Miami FL",
            "TCU", "West Virginia", "Providence", "San Francisco", "George Washington",
            "Kansas St.", "Utah", "Syracuse", "Utah St.", "South Florida", "Notre Dame",
            "LSU", "Northwestern", "Memphis", "DePaul", "Arizona St.", "Georgetown",
            "UNLV", "Virginia Tech", "Xavier", "Pittsburgh", "Dayton", "Grand Canyon",
            "Butler", "Saint Louis", "Liberty", "Wake Forest", "UCF", "Minnesota",
            "Florida St.", "Georgia Tech", "California", "Santa Clara", "Colorado St.",
            "Loyola Chicago", "New Mexico", "Yale", "Oregon St.", "UC Irvine", "North Texas",
            "George Mason", "Akron", "Rutgers", "Illinois St.", "Colorado", "Saint Joseph's",
            "Penn St.", "Stanford", "McNeese St.", "Boston College", "Northern Iowa",
            "South Carolina", "Miami OH", "Bradley", "High Point", "Belmont", "Duquesne",
            "UC Santa Barbara", "Kennesaw St.", "Tulane", "UAB", "New Mexico St.", "Seattle",
            "Hawaii", "UNC Wilmington", "Utah Valley", "Abilene Christian", "Wichita St.",
            "Furman", "Seton Hall", "Murray St.", "Temple", "Radford", "Richmond", "Kent St.",
            "Nevada", "St. Thomas", "Arkansas St.", "Towson", "Loyola Marymount", "UTSA",
            "St. Bonaventure", "Drake", "James Madison", "Southern Illinois", "Tulsa",
            "Little Rock", "Washington St.", "Charleston", "UC San Diego", "Ohio", "Troy",
            "Middle Tennessee", "Florida Atlantic", "San Diego", "Nebraska Omaha", "Fordham",
            "UTEP", "South Dakota St.", "Chattanooga", "Cal Baptist", "Iona", "Louisiana Tech",
            "Wyoming", "Harvard", "Davidson", "Western Kentucky", "Rhode Island", "Illinois Chicago",
            "Elon", "Jacksonville St.", "Southeast Missouri St.", "Siena", "Florida Gulf Coast",
            "Brown", "Eastern Kentucky", "Missouri St.", "Campbell", "Cornell", "Massachusetts",
            "FIU", "Old Dominion", "East Tennessee St.", "William & Mary", "North Alabama",
            "Winthrop", "Robert Morris", "Idaho", "Vermont", "Princeton", "Jackson St.",
            "South Alabama", "Hampton", "Monmouth", "Rice", "Southern", "Bethune Cookman",
            "Cal St. Northridge", "Bowling Green", "Marist", "Stephen F. Austin", "Louisiana",
            "Incarnate Word", "East Carolina", "Dartmouth", "La Salle", "Lamar", "Manhattan",
            "Navy", "Sacred Heart", "Youngstown St.", "Georgia Southern", "Fresno St.", "Wright St.",
            "UT Arlington", "Marshall", "Evansville", "Texas A&M Corpus Chris", "Ball St.",
            "San Jose St.", "Charlotte", "Montana St.", "Quinnipiac", "Cal St. Bakersfield",
            "Northern Arizona", "Northeastern", "Longwood", "Northwestern St.", "UNC Asheville",
            "Appalachian St.", "Pacific", "Montana", "Indiana St.", "Cal Poly", "Lipscomb",
            "Northern Colorado", "SIU Edwardsville", "Merrimack", "Oakland", "Bryant",
            "Samford", "North Dakota St.", "Wofford", "Texas St.", "Hofstra", "Coastal Carolina",
            "Columbia", "Cleveland St.", "Austin Peay", "Milwaukee", "Queens", "Toledo",
            "Houston Christian", "Jacksonville", "Sam Houston St.", "Sacramento St.", "Colgate",
            "Boston University", "Southeastern Louisiana", "Green Bay", "Purdue Fort Wayne",
            "UT Rio Grande Valley", "Texas Southern", "Presbyterian", "UC Davis", "Tennessee St.",
            "Grambling St.", "Charleston Southern", "Mount St. Mary's", "Drexel", "Tarleton St.",
            "Portland", "Delaware", "UNC Greensboro", "Mercer", "VMI", "Utah Tech", "Lehigh",
            "Southern Utah", "Central Michigan", "Lafayette", "Nicholls St.", "Georgia St.",
            "Valparaiso", "UC Riverside", "South Dakota", "Bucknell", "Weber St.", "UMBC",
            "Southern Miss", "Penn", "Pepperdine", "Eastern Illinois", "American", "Northern Kentucky",
            "Southern Indiana", "Saint Peter's", "Eastern Washington", "Stony Brook", "Norfolk St.",
            "Detroit Mercy", "Northern Illinois", "New Orleans", "Maine", "Lindenwood", "LIU",
            "Morehead St.", "Fairfield", "Wagner", "Western Carolina", "Central Connecticut",
            "South Carolina St.", "Western Michigan", "Tennessee Tech", "Loyola MD", "Eastern Michigan",
            "Air Force", "Alcorn St.", "Alabama A&M", "Portland St.", "UMKC", "Alabama St.", "Albany",
            "Rider", "Stonehill", "UMass Lowell", "Oral Roberts", "Idaho St.", "Long Beach St.",
            "Chicago St.", "Bellarmine", "Le Moyne", "Denver", "Holy Cross", "North Dakota",
            "Canisius", "Binghamton", "Florida A&M", "USC Upstate", "Gardner Webb", "The Citadel",
            "Delaware St.", "Prairie View A&M", "Niagara", "NJIT", "Tennessee Martin", "North Carolina Central",
            "Buffalo", "North Carolina A&T", "Saint Francis", "Howard", "Morgan St.", "Texas A&M Commerce",
            "Cal St. Fullerton", "New Hampshire", "Stetson", "Army", "North Florida", "Western Illinois",
            "Louisiana Monroe", "New Haven", "IU Indy", "Fairleigh Dickinson", "Maryland Eastern Shore",
            "Central Arkansas", "West Georgia", "Mercyhurst", "Arkansas Pine Bluff", "Coppin St.",
            "Mississippi Valley St."
        ];

        $teams = [];
        foreach ($kenpomTeams as $value) {
            if (in_array($value['TeamName'], $allowedSchools)) {
                $teams[] = $value['TeamName'];
                Player::updateOrCreate(
                    ['name' => $value['TeamName']], 
                    [
                        'win'      => $value['Wins'],
                        'lose'     => $value['Losses'],
                        'position' => $value['RankAdjEM'],
                    ]
                );
            }
        }

         // Schools in your list but NOT in the API
          $missingSchools = array_diff($allowedSchools, $teams);



        return response()->json([
            "message"  => "created entries",
                "teams" => $teams , 
            "nOTSCHOOLS" =>  $missingSchools
        ]);
    }

    public function getTeamsNameList()
    {
        $apiKey = env('SPORTSDATA_API_KEY');

        // Fetch all teams from the API
        $response = Http::withHeaders([
            'Ocp-Apim-Subscription-Key' => $apiKey,
        ])->get('https://api.sportsdata.io/v3/cbb/scores/json/Teams');

        $allTeamsData = $response->json(); // already an array

        // Array of school names to filter
        $allowedSchools = [
            "Houston", "Duke", "Michigan", "Purdue", "Florida", "BYU", "Illinois",
            "St. John's", "UCLA", "Connecticut", "Louisville", "Arizona", "Tennessee",
            "Kentucky", "Iowa St.", "Arkansas", "Kansas", "North Carolina", "Ohio St.",
            "Alabama", "Vanderbilt", "Michigan St.", "Creighton", "Gonzaga", "USC",
            "Auburn", "Texas Tech", "Missouri", "Wisconsin", "Oregon", "Oklahoma",
            "Cincinnati", "Georgia", "Baylor", "Virginia", "Texas", "Texas A&M",
            "Iowa", "N.C. State", "Mississippi St.", "Maryland", "Indiana", "Mississippi",
            "Nebraska", "San Diego St.", "SMU", "Oklahoma St.", "Washington", "Boise St.",
            "Villanova", "VCU", "Clemson", "Marquette", "Saint Mary's", "Miami FL",
            "TCU", "West Virginia", "Providence", "San Francisco", "George Washington",
            "Kansas St.", "Utah", "Syracuse", "Utah St.", "South Florida", "Notre Dame",
            "LSU", "Northwestern", "Memphis", "DePaul", "Arizona St.", "Georgetown",
            "UNLV", "Virginia Tech", "Xavier", "Pittsburgh", "Dayton", "Grand Canyon",
            "Butler", "Saint Louis", "Liberty", "Wake Forest", "UCF", "Minnesota",
            "Florida St.", "Georgia Tech", "California", "Santa Clara", "Colorado St.",
            "Loyola Chicago", "New Mexico", "Yale", "Oregon St.", "UC Irvine", "North Texas",
            "George Mason", "Akron", "Rutgers", "Illinois St.", "Colorado", "Saint Joseph's",
            "Penn St.", "Stanford", "McNeese St.", "Boston College", "Northern Iowa",
            "South Carolina", "Miami OH", "Bradley", "High Point", "Belmont", "Duquesne",
            "UC Santa Barbara", "Kennesaw St.", "Tulane", "UAB", "New Mexico St.", "Seattle",
            "Hawaii", "UNC Wilmington", "Utah Valley", "Abilene Christian", "Wichita St.",
            "Furman", "Seton Hall", "Murray St.", "Temple", "Radford", "Richmond", "Kent St.",
            "Nevada", "St. Thomas", "Arkansas St.", "Towson", "Loyola Marymount", "UTSA",
            "St. Bonaventure", "Drake", "James Madison", "Southern Illinois", "Tulsa",
            "Little Rock", "Washington St.", "Charleston", "UC San Diego", "Ohio", "Troy",
            "Middle Tennessee", "Florida Atlantic", "San Diego", "Nebraska Omaha", "Fordham",
            "UTEP", "South Dakota St.", "Chattanooga", "Cal Baptist", "Iona", "Louisiana Tech",
            "Wyoming", "Harvard", "Davidson", "Western Kentucky", "Rhode Island", "Illinois Chicago",
            "Elon", "Jacksonville St.", "Southeast Missouri St.", "Siena", "Florida Gulf Coast",
            "Brown", "Eastern Kentucky", "Missouri St.", "Campbell", "Cornell", "Massachusetts",
            "FIU", "Old Dominion", "East Tennessee St.", "William & Mary", "North Alabama",
            "Winthrop", "Robert Morris", "Idaho", "Vermont", "Princeton", "Jackson St.",
            "South Alabama", "Hampton", "Monmouth", "Rice", "Southern", "Bethune Cookman",
            "Cal St. Northridge", "Bowling Green", "Marist", "Stephen F. Austin", "Louisiana",
            "Incarnate Word", "East Carolina", "Dartmouth", "La Salle", "Lamar", "Manhattan",
            "Navy", "Sacred Heart", "Youngstown St.", "Georgia Southern", "Fresno St.", "Wright St.",
            "UT Arlington", "Marshall", "Evansville", "Texas A&M Corpus Chris", "Ball St.",
            "San Jose St.", "Charlotte", "Montana St.", "Quinnipiac", "Cal St. Bakersfield",
            "Northern Arizona", "Northeastern", "Longwood", "Northwestern St.", "UNC Asheville",
            "Appalachian St.", "Pacific", "Montana", "Indiana St.", "Cal Poly", "Lipscomb",
            "Northern Colorado", "SIU Edwardsville", "Merrimack", "Oakland", "Bryant",
            "Samford", "North Dakota St.", "Wofford", "Texas St.", "Hofstra", "Coastal Carolina",
            "Columbia", "Cleveland St.", "Austin Peay", "Milwaukee", "Queens", "Toledo",
            "Houston Christian", "Jacksonville", "Sam Houston St.", "Sacramento St.", "Colgate",
            "Boston University", "Southeastern Louisiana", "Green Bay", "Purdue Fort Wayne",
            "UT Rio Grande Valley", "Texas Southern", "Presbyterian", "UC Davis", "Tennessee St.",
            "Grambling St.", "Charleston Southern", "Mount St. Mary's", "Drexel", "Tarleton St.",
            "Portland", "Delaware", "UNC Greensboro", "Mercer", "VMI", "Utah Tech", "Lehigh",
            "Southern Utah", "Central Michigan", "Lafayette", "Nicholls St.", "Georgia St.",
            "Valparaiso", "UC Riverside", "South Dakota", "Bucknell", "Weber St.", "UMBC",
            "Southern Miss", "Penn", "Pepperdine", "Eastern Illinois", "American", "Northern Kentucky",
            "Southern Indiana", "Saint Peter's", "Eastern Washington", "Stony Brook", "Norfolk St.",
            "Detroit Mercy", "Northern Illinois", "New Orleans", "Maine", "Lindenwood", "LIU",
            "Morehead St.", "Fairfield", "Wagner", "Western Carolina", "Central Connecticut",
            "South Carolina St.", "Western Michigan", "Tennessee Tech", "Loyola MD", "Eastern Michigan",
            "Air Force", "Alcorn St.", "Alabama A&M", "Portland St.", "UMKC", "Alabama St.", "Albany",
            "Rider", "Stonehill", "UMass Lowell", "Oral Roberts", "Idaho St.", "Long Beach St.",
            "Chicago St.", "Bellarmine", "Le Moyne", "Denver", "Holy Cross", "North Dakota",
            "Canisius", "Binghamton", "Florida A&M", "USC Upstate", "Gardner Webb", "The Citadel",
            "Delaware St.", "Prairie View A&M", "Niagara", "NJIT", "Tennessee Martin", "North Carolina Central",
            "Buffalo", "North Carolina A&T", "Saint Francis", "Howard", "Morgan St.", "Texas A&M Commerce",
            "Cal St. Fullerton", "New Hampshire", "Stetson", "Army", "North Florida", "Western Illinois",
            "Louisiana Monroe", "New Haven", "IU Indy", "Fairleigh Dickinson", "Maryland Eastern Shore",
            "Central Arkansas", "West Georgia", "Mercyhurst", "Arkansas Pine Bluff", "Coppin St.",
            "Mississippi Valley St."
        ];

        $teams = [];
        foreach ($allTeamsData as $value) {
            if (in_array($value['School'], $allowedSchools)) {
                $teams[] = $value['School'];
                Player::updateOrCreate(
                    ['name' => $value['School']], 
                    [
                        'win'      => $value['Wins'],
                        'lose'     => $value['Losses'],
                        'position' => $value['ApRank'],
                        'logo'     => $value['TeamLogoUrl'],
                    ]
                );
            }
        }

         // Schools in your list but NOT in the API
          $missingSchools = array_diff($allowedSchools, $teams);



        return response()->json([
            "message"  => "created entries",
                "teams" => $teams , 
            "nOTSCHOOLS" =>  $missingSchools
        ]);
    }



    public function scores($date)
    {
        $apiKey = env('SPORTSDATA_API_KEY');
        $response = Http::get('https://api.sportsdata.io/v3/cbb/scores/json/GamesByDate/'.$date, [
            'key' => $apiKey
        ]);
        return response()->json($response->json());
    }

    public function PlayersBasic($teamAbbreviation)
    {
        $apiKey = env('SPORTSDATA_API_KEY');
        $response = Http::get('https://api.sportsdata.io/v3/cbb/scores/json/PlayersBasic/'.$teamAbbreviation, [
            'key' => $apiKey
        ]);
        return response()->json($response->json());
    }


    public function createLeague(Request $request)
    {
        try {
            $request->validate([
                'name'       => 'required|string|max:255|min:3',
                'team_limit' => 'required|in:8,10,12',
                'leagues_type' => 'required|string|min:1|max:255',
                'scoring_types' => 'required|string|min:1|max:255',
                'image'        =>   'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $imageUrl='';

        if($request->image)
        {
            $file = $request->file('image');

            // Generate unique filename
            $filename = time() . '_' . $file->getClientOriginalName();
    
            // Store in storage/app/public/users
            $file->storeAs('leagues', $filename, 'public');
    
            // Get public URL
            $imageUrl = 'storage/leagues/' . $filename;

            $fullurl= asset($imageUrl);
        }

        // if($request->image)
        // {
        //     $base64Image = $request->image;

        //     $base64Image = preg_replace('#^data:image/\w+;base64,#i', '', $base64Image);

        //     // Decode Base64
        //     $imageData = base64_decode($base64Image);

        //     // Generate a unique filename
        //     $filename = 'generated_image_' . time() . '.png';

        //     // Store in storage/app/public/images
        //     Storage::disk('public')->put('leagues/' . $filename, $imageData);

        //     // Get the public URL
        //     $imageUrl = asset('storage/leagues/' . $filename);
        // }

        $code = Str::upper(Str::random(6));

        $league = League::create([
            'name' => $request->name,
            'team_limit' => $request->team_limit,
            'leagues_type' => $request->leagues_type,
            'scoring_types' => $request->scoring_types,
            'draft_datetime' => Carbon::now()->addDays(7), 
            'image' => $imageUrl,
            'invite_code' => $code,
            'status' => 'pre_draft',
            'created_by' => Auth::id(),
            'draft_type' => 'Online Draft',
            'draft_order'  => 'Manual Input'
        ]);

        $league->users()->attach(Auth::id(), ['draft_order' => 1]);

        Team::create([
            'league_id' => $league->id,
            'user_id' => Auth::id(),
            'name' => Auth::user()->name . "'s Team",
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'League Added successful!',
            'league'  => $league
        ]);
        
    }

    public function testnewcreate(Request $request)
    {
       die('Tested');
    }

    public function join(Request $request)
    {
        try {
            $request->validate([
                'id'       => 'required',
            ]);
        } catch (ValidationException $e) {

            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $league = League::where('invite_code', $request->id)->first();

        if(!$league)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid invite code'
            ], 422);
        }
        

        if ($league->users()->count() >= $league->team_limit) {
            return response()->json([
                'status' => 'error',
                'message' => 'League is full',
            ], 422);
        }

        $team= Team::where('league_id', $league->id)->where('user_id', Auth::id())->first();

        if ($team) {
            return response()->json([
                'status' => 'error',
                'message' => 'Already joined.',
            ], 422);
        }

        $nextOrder = $league->users()->count() + 1;

        $league->users()->attach(Auth::id(), ['draft_order' => $nextOrder]);

        Team::create([
            'league_id' => $league->id,
            'user_id' => Auth::id(),
            'name' => Auth::user()->name . "'s Team",
        ]);

        $users = User::Join('user_fcm_tokens' , 'users.id' , '=' , 'user_fcm_tokens.user_id')
                ->where('users.id', $league->created_by)
                ->first();

        $content= Auth::user()->name. " successfully joined your league with the invitation code.";

            if($users)
            {
                //print_r($users->fcm_token); 
                // print_r($users->user_id); 
                // die();
                
                sendFirebaseNotification(
                    $users->fcm_token,
                    "A new member has joined your league.",
                    $content,
                    $users->user_id,
                    'joined_league'
                );
            }

        return response()->json([
            'status' => 'success',
            'message' => 'League joined successful!',
        ]);
    }

    public function leaguesdetailbyinviteCode(Request $request)
    {
        try {
            $request->validate([
                'id'       => 'required',
            ]);
        } catch (ValidationException $e) {

            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $league = League::with('creator')->where('invite_code', $request->id)->first();

        if(!$league)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid invite code'
            ], 422);
        }
        
        return response()->json([
            'status' => 'success',
            'message' => 'League data fetched successful!',
            'league' => $league
        ]);
    }

    public function scheduledraft(Request $request)
    {
        try {
            $request->validate([
                'draft_type' => 'required',
                'draft_datetime' => 'required|date_format:Y-m-d H:i:s',
                'league_id'   => 'required|exists:leagues,id',
                'time_per_pick' => 'required|integer|min:15|max:1800',
                'draft_order' => 'required'
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $league = League::findOrFail($request->league_id);

        // print_r(Carbon::now()); 
        // print_r($request->draft_datetime);
        // return;  

        // Schedule job 30 minutes before draft start
        $reminderTime = Carbon::parse($request->draft_datetime)->subMinutes(1);

        SendDraftReminderNotification::dispatch($league)->delay($reminderTime);


        $league->update([
            'draft_type'  => $request->draft_type,
            'draft_datetime'  => $request->draft_datetime,
            'time_per_pick' =>  $request->time_per_pick,
            'draft_order' => $request->draft_order
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'League draft updated successfully!',
        ]);
    }

    public function myCreatedLeagues()
    {
        $leagues = League::where('created_by', auth()->id())
                    ->withCount('teams')
                    ->latest()
                    ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Fetched my leagues successfully!',
            'leagues' => $leagues
        ]);
    }

    public function allLeagues()
    {
        $leagues = League::with('creator')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Fetched all leagues successfully!',
            'leagues' => $leagues
        ]);
    }

    public function allplayers(Request $request)
    {
        // You can pass ?page=2&per_page=20 in the URL
        $perPage = $request->get('per_page', 10); // default 10 items per page

        $teams = Player::paginate($perPage);

        return response()->json([
            'status'  => 'success',
            'message' => 'Fetched players successfully!',
            'teams'   => $teams, // includes data + pagination meta
        ]);
    }

    public function LeaguesbyID(Request $request)
    {
        $leagues = League::with('creator')->where('id', $request->id)->first();

        // Fetch teams for this league
        $teams = Team::where('league_id', $request->id)->get();

        foreach ($teams as $team) {
            $user = User::find($team->user_id);
            $team->user_image = $user ? asset($user->image) : null;
        }


        if(!$leagues)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'League not exist',
            ]);
        }
        else
        {
            return response()->json([
                'status' => 'success',
                'message' => 'Fetched league successfully!',
                'leagues' => $leagues,
                'members'   => $teams,
            ]);
        }
    }

    public function LeaguesjoinedbyUser(Request $request)
    {
        // Get all teams where current user has joined
        $teams = Team::where('user_id', Auth::id())->get();

        if ($teams->isEmpty()) {
            return response()->json([
                'status' => 'error',
                'message' => 'User has not joined any league',
            ]);
        }

        // Extract all league_ids from those teams
        $leagueIds = $teams->pluck('league_id');

        // Get full league details for those IDs
        $leagues = League::with('creator')->whereIn('id', $leagueIds)->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Fetched joined leagues successfully!',
            'leagues' => $leagues,
            'teams'   => $teams, // optional: also return their teams
        ]);
    }

    public function allpolicy()
    {
        $Policy = Policy::get();

        return response()->json([
            'status' => 'success',
            'message' => 'Fetched all pages successfully!',
            'pages' => $Policy
        ]);
    }
    public function checkTeamChanges(Request $request)
    {
        try {
            $request->validate([
                'league_id' => 'required|exists:leagues,id',
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $user_id = Auth::id();
        $league_id= $request->league_id;
        // $league = League::find($league_id);
        // $today = now();

        $team='';
        
        $team = Team::where('user_id', $user_id)->where('league_id', $league_id)->first();

        if(!$team)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'User is not a valid member of this league.',
            ], 422);
        }
        
        // Get user's changes for this league
        $userChange = UserTeamChange::where('user_id', $user_id)
                        ->where('league_id', $league_id)
                        ->first();

        $changesCount = $userChange ? $userChange->changes_count : 0;

        return response()->json([
            'status' => 'success',
            'changes_count' => $changesCount,
            'can_add_or_drop' => $changesCount < 2
        ]);
    }
    public function DropTeams(Request $request)
    {

        try {
            $request->validate([
                'league_id'   => 'required|exists:leagues,id',
                'drop_team'  => 'required'
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $user = Auth::user();
        $user_id = Auth::id();
        // print_r($user_id); 
        // return; 

        $league_id= $request->league_id;
        $league = League::find($league_id);
        $today = now();

        $team='';
        
        $team = Team::where('user_id', $user_id)->where('league_id', $league_id)->first();

        if(!$team)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'User is not a valid member of this league.',
            ], 422);
        }
        
        // 1. Check deadline
        if ($today->gt(Carbon::parse('jan 1'))) {
            return response()->json(['status' => 'error', 'message' => 'Teams update deadline has passed.'], 422);
        }
        
        // 2. Check how many teams user has changed
        $exist = UserTeamChange::where('user_id', $user_id)->where('league_id', $league_id)->first();
        if($exist && $exist->changes_count >= 2)
        {
            return response()->json(['status' => 'error', 'message' => 'You can only drop up to 2 teams during the season.'], 422);
        }

        $teamID = $team->id;
        $player_id = $request->add_team;
        
        // 3. Add team
        $alreadyExist = Player::join('draft_picks', function ($join) use ($league_id, $teamID, $player_id) {
            $join->on('players.id', '=', 'draft_picks.player_id')
                    ->where('draft_picks.league_id', $league_id)
                    //->where('draft_picks.team_id', $teamID);
                    ->where('draft_picks.player_id', $player_id);
        })
        ->select('players.*') 
        ->first();

        if($alreadyExist)
        {
            return response()->json(['status' => 'error', 'message' => 'This team is not available to be added.'], 422);
        }
        else
        {
            $drop_player_id=$request->drop_team;

            DraftPick::where('team_id', $teamID )
                    ->where('player_id', $drop_player_id)
                    ->where('league_id', $request->league_id)
                    ->delete();

            // DraftPick::create([
            //     'league_id'=>  $request->league_id,
            //     'user_id' => $user_id,
            //     'team_id' => $teamID,
            //     'player_id' => $player_id,
            //     'pick_number' => '1',
            //     'picked_at' => Carbon::now(),
            // ]);
        }
        // 5. Increment the counter
        $user->incrementTeamsChangedCount($league->id);
        
        return response()->json(['status' => 'success' , 'message' => 'Team successfully dropped']);
    }

    public function addDropTeams(Request $request)
    {

        try {
            $request->validate([
                'league_id'   => 'required|exists:leagues,id',
                'add_team'   => 'required',
                'drop_team'  => 'required'
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $user = Auth::user();
        $user_id = Auth::id();
        // print_r($user_id); 
        // return; 

        $league_id= $request->league_id;
        $league = League::find($league_id);
        $today = now();

        $team='';
        
        $team = Team::where('user_id', $user_id)->where('league_id', $league_id)->first();

        if(!$team)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'User is not a valid member of this league.',
            ], 422);
        }
        
        // 1. Check deadline
        if ($today->gt(Carbon::parse('jan 1'))) {
            return response()->json(['status' => 'error', 'message' => 'Add/drop deadline has passed.'], 422);
        }
        
        // 2. Check how many teams user has changed
        $exist = UserTeamChange::where('user_id', $user_id)->where('league_id', $league_id)->first();
        if($exist && $exist->changes_count >= 2)
        {
            return response()->json(['status' => 'error', 'message' => 'You can only add/drop up to 2 teams during the season.'], 422);
        }

        $teamID = $team->id;
        $player_id = $request->add_team;
        
        // 3. Add team
        $alreadyExist = Player::join('draft_picks', function ($join) use ($league_id, $teamID, $player_id) {
            $join->on('players.id', '=', 'draft_picks.player_id')
                    ->where('draft_picks.league_id', $league_id)
                    //->where('draft_picks.team_id', $teamID);
                    ->where('draft_picks.player_id', $player_id);
        })
        ->select('players.*') 
        ->first();

        if($alreadyExist)
        {
            return response()->json(['status' => 'error', 'message' => 'This team is not available to be added.'], 422);
        }
        else
        {
            $drop_player_id=$request->drop_team;

            DraftPick::where('team_id', $teamID )
                    ->where('player_id', $drop_player_id)
                    ->where('league_id', $request->league_id)
                    ->delete();

            DraftPick::create([
                'league_id'=>  $request->league_id,
                'user_id' => $user_id,
                'team_id' => $teamID,
                'player_id' => $player_id,
                'pick_number' => '1',
                'picked_at' => Carbon::now(),
            ]);
        }
        // 5. Increment the counter
        $user->incrementTeamsChangedCount($league->id);
        
        return response()->json(['status' => 'success' , 'message' => 'Team successfully added/dropped']);
    }

    public function LeaveLeague(Request $request)
    {

        try {
            $request->validate([
                'league_id'   => 'required|exists:leagues,id',
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $league_id= $request->league_id;

        $user = Auth::user();
        $user_id = Auth::id();
        $league = League::find($league_id);

        $team='';
        
        $team = Team::where('user_id', $user_id)->where('league_id', $league_id)->first();

        if(!$team)
        {
            return response()->json([
                'status' => 'error',
                'message' => 'You are not a valid member of this league.',
            ], 422);
        }

        if($league->created_by == $user_id)
        {
            return response()->json(['status' => 'error', 'message' => 'Owner cannot leave the league.'], 403);
        }

        $now = Carbon::now();
        if ($now->gte($league->draft_datetime)) {
            return response()->json([
                'error' => 'You cannot leave the league after the season has started.'
            ], 403);
        }

        // 4. Remove user from league
        $teams = Team::where('league_id', $league_id)
             ->where('user_id', $user_id)
             ->delete();

        $league->users()->detach($user_id);

        return response()->json(['status' => 'success', 'message' => 'You have left the league.']);

    }


    public function DeleteLeague(Request $request)
    {

        try {
            $request->validate([
                'league_id'   => 'required|exists:leagues,id',
            ]);
        } catch (ValidationException $e) {
            $allErrors = implode(',', Arr::flatten($e->errors()));

            return response()->json([
                'status' => 'error',
                'message' => $allErrors
            ], 422);
        }

        $leagueID= $request->league_id;

        $league = League::findOrFail($leagueID);

        $creater_id= $league->creator->id;

        if($creater_id != Auth::id())
        {
            return response()->json([
                'status' => 'error',
                'message' => 'You are not authorized to delete the league.'
            ], 422);
        }

        DB::table('league_user')->where('league_id', $leagueID)->delete();
        Team::where('league_id', $leagueID)->delete();

        
        $league->delete();  

        return response()->json(['status' => 'success', 'message' => 'League has been deleted successfully.']);

    }


}
