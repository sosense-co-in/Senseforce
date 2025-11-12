<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ServiceReport extends Model
{
    protected $table = 'service_reports';

    protected $guarded = [];

    public function issue()
    {
        return $this->belongsTo('App\Issue', 'issue_id');
    }
}
