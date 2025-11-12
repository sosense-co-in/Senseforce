<?php

namespace App;

use App\Traits\ByRoleScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Todo extends Model
{
    use ByRoleScope;
    public function user(): BelongsTo
    {
        return $this->belongsTo(user::class);
    }
    public function owner()
    {
        return $this->belongsTo('App\User', 'created_by');
    }
}
