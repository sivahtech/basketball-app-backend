<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class League extends Model
{
    protected $appends = ['image_url']; // automatically included in JSON

    protected $hidden = ['image', 'email_verified_at', 'password', 'status', 'remember_token', 'created_at', 'updated_at'];

    protected $fillable = ['name', 'created_by','leagues_type' , 'scoring_types', 'draft_datetime', 'draft_type', 'image', 'team_limit', 'draft_order', 'time_per_pick' , 'invite_code', 'status' ,'settings'];

    public function users() {
        return $this->belongsToMany(User::class)->withPivot('draft_order')->withTimestamps();
    }

    public function teams() {
        return $this->hasMany(Team::class);
    }

    // Optional: get all users through teams
    public function members()
    {
        return $this->teams->flatMap(function($team) {
            return $team->users;
        });
    }

  /*  public function users()
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }
*/

    // Accessor to generate full URL
    public function getImageUrlAttribute()
    {
        return $this->image ? asset($this->image) : null;
    }

    
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function draftPicks()
    {
        return $this->hasMany(DraftPick::class);
    }
}
