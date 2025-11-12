<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Organization extends Model
{
    protected $table="organizations";

    protected $fillable =['org_name','line_of_business','email','mobile_no','website','location_id','address_line1','address_line2','country_id','state_id','city_id','zipcode','created_by','updated_by'];

    public function state()
    {
        return $this->belongsTo(State::class, 'state_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }
    public function org_type()
    {
        return $this->belongsTo(LineOfBusiness::class, 'line_of_business');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

}
