<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    protected $fillable = ['name', 'win', 'lose', 'position', 'logo','kenpom_rating', 'kenpom_rank'];
}
