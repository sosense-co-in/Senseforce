<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class NewCall extends Model
{
    public $guarded = [];

    public function new_callable()
    {
        return $this->morphTo();

    }
    public function owner()
    {
        return $this->belongsTo('App\User', 'created_by');
    }

    public function modefied_by()
    {
        return $this->belongsTo('App\User', 'updated_by');
    }
}
