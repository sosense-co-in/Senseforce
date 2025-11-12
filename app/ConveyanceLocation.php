<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ConveyanceLocation extends Model
{
    protected $table = 'conveyance_locations';
    protected $fillable =['from_location','to_location','route','company_name','created_by','updated_by'];



    /**
     * Get the user that owns the ConveyanceLocation
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
/**
 * Get all of the comments for the ConveyanceLocation
 *
 * @return \Illuminate\Database\Eloquent\Relations\HasMany
 */

    /**
     * Get the user that owns the ConveyanceLocation
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function conveyance()
    {
        return $this->belongsTo(Conveyance::class, 'conveyance_id', 'id');
    }
}
