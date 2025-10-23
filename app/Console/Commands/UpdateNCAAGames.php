<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Game;
use App\Models\TeamStat;
use App\Models\Team;
use Illuminate\Support\Facades\Http;

class UpdateNCAAGames extends Command
{
    protected $signature = 'ncaa:update-games';
    protected $description = 'Fetch and update NCAA game scores from Sportradar';

    public function handle()
    {
        $baseUrl = config('services.sportradar.base_url');
        $apiKey = config('services.sportradar.api_key');

        $url = "{$baseUrl}/games/live.json?api_key={$apiKey}";
        $response = Http::get($url);

        if ($response->failed()) {
            $this->error("Failed to fetch data from Sportradar: " . $response->body());
            return;
        }

        $gamesData = $response->json()['games'] ?? [];

        foreach ($gamesData as $data) {
            $game = Game::updateOrCreate(
                ['external_id' => $data['id']],
                [
                    'home_team_id' => $this->mapTeam($data['home']['id']),
                    'away_team_id' => $this->mapTeam($data['away']['id']),
                    'start_time'   => $data['scheduled'],
                    'home_score'   => $data['home']['points'] ?? null,
                    'away_score'   => $data['away']['points'] ?? null,
                    'status'       => $data['status']
                ]
            );

            if (in_array($data['status'], ['closed', 'final'])) {
                $this->updateTeamStats($game);
            }
        }

        $this->info('✅ NCAA games updated successfully from Sportradar.');
    }

    private function mapTeam($externalId)
    {
        return Team::where('external_id', $externalId)->value('id');
    }

    private function updateTeamStats(Game $game)
    {
        $homeStat = TeamStat::firstOrCreate(['team_id' => $game->home_team_id]);
        $awayStat = TeamStat::firstOrCreate(['team_id' => $game->away_team_id]);

        if ($game->home_score > $game->away_score) {
            $homeStat->increment('wins');
            $awayStat->increment('losses');
        } else {
            $awayStat->increment('wins');
            $homeStat->increment('losses');
        }
    }
}

