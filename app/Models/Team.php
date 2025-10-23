<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    protected $fillable = ['league_id', 'user_id', 'name', 'roster', 'kenpom_rating', 'kenpom_rank'];

    public function league() {
        return $this->belongsTo(League::class);
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
    public function draftPicks()
    {
        return $this->hasMany(DraftPick::class);
    }
    public function stats()
    {
        return $this->hasOne(TeamStat::class);
    }
    public function player()
    {
        return $this->belongsTo(Player::class, 'player_id'); // foreign key in teams table
    }
}
