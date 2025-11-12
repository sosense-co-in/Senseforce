<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserEmailConfig extends Model
{
    protected $table = 'user_email_configs';
    protected $guarded = [];

    public function user(){
        return $this->belongsTo(User::class,'user_id');
    }
}
