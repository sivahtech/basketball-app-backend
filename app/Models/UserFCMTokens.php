<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserFCMTokens extends Model
{
    protected $fillable = ['user_id', 'fcm_token'];

    protected $table = 'user_fcm_tokens';
}
