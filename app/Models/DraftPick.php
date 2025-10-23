<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DraftPick extends Model
{
    protected $fillable = ['league_id','team_id','player_id','pick_number','picked_at'];

    public function league(){ return $this->belongsTo(League::class); }
    public function team(){ return $this->belongsTo(Team::class); }
    public function player(){ return $this->belongsTo(Player::class); }
}
