<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class FollowupCall extends Model
{
    protected $fillable = [
        'subject',
        'contact_id',
        'followup_date',
        'followup_time',
        'is_followed',
        'created_by',
        'updated_by'
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }
}
