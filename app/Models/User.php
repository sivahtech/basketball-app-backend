<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\UserTeamChange;

use Illuminate\Database\Eloquent\Model;

class User extends Authenticatable 
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $appends = ['image_url']; // automatically included in JSON

    // Accessor to generate full URL
    public function getImageUrlAttribute()
    {
        return $this->image ? asset($this->image) : null;
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $guarded=[];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'email_verified_at',
        'password',
        'status',
        'remember_token',
        'image',
        'created_at', 
        'updated_at'
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    
    public function leagues() {
        return $this->belongsToMany(League::class)->withPivot('draft_order')->withTimestamps();
    }

    public function fcmTokens()
    {
        return $this->hasMany(UserFCMTokens::class);
    }


     public function teamChanges()
     {
         return $this->hasMany(UserTeamChange::class);
     }
 

     public function teamsChangedCount($leagueId): int
     {
         $record = $this->teamChanges()->where('league_id', $leagueId)->first();
         return $record ? $record->changes_count : 0;
     }
 

     public function incrementTeamsChangedCount($leagueId)
     {
         $record = $this->teamChanges()->firstOrCreate(
             ['league_id' => $leagueId],
             ['changes_count' => 0]
         );
         $record->increment('changes_count');
     }


}