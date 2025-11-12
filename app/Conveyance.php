<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Conveyance extends Model
{
    protected $fillable = ['date'];

    /**
     * Get the user that owns the Conveyance
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'created_by', 'id');
    }
    public function designation()
    {
        return $this->belongsTo(Designation::class, 'created_by', 'id');
    }
    public function conveyance_locs()
    {
        return $this->hasMany(ConveyanceLocation::class, 'conveyance_id', 'id');
    }

    // In Conveyance model
    public function getDurationAttribute()
    {
        if (!$this->approx_starting_time || !$this->approx_ending_time) {
            return 0;
        }

        $start = Carbon::parse($this->approx_starting_time);
        $end = Carbon::parse($this->approx_ending_time);

        return $end->diffInHours($start);
    }
}
