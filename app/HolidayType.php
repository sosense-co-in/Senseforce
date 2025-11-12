<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class HolidayType extends Model
{
    protected $table="ms_holiday_types";
    protected $fillable =['name','description','created_by','updated_by'];
}
