<?php

namespace App;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable,HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'first_name','middle_name','last_name','mobile','email', 'password','slug','profile_img','is_active','is_invited'
   ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
    public function employee()
    {
        return $this->hasOne(Employee::class, 'fk_user_id');
    }

    public function emailConfig(){
        return $this->hasOne(UserEmailConfig::class,'user_id');
    }

    public function calls()
    {
        return $this->hasMany('App\NewCall','created_by');
    }
    public function accounts()
    {
        return $this->hasMany('App\Account','created_by');
    }
    public function oppts()
    {
        return $this->hasMany('App\Opportunities','created_by');
    }
    
    public function conyence()
    {
        return $this->hasOne(Conveyance::class, 'created_by', 'id');
    }

}
