<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $table="ms_countries";

    protected $fillable = ['short_name','name'];
    public static function countryData()
    {
        return collect([
            [
                'id'=>101,
                'short_name'=>'IN',
                'name'=>'India',
            ],
            [
                'id'=>102,
                'short_name'=>'USA',
                'name'=>'United State',
            ],
        ]);
    }
}
