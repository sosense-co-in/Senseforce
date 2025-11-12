<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $table="ms_locations";
    protected $fillable =['name','fk_city_id','created_by','updated_by'];
}
