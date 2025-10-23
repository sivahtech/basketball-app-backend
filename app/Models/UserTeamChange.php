<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserTeamChange extends Model
{
    protected $table = 'user_team_changes';
    protected $fillable = ['user_id', 'league_id', 'changes_count'];
}