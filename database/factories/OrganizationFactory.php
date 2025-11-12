<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */

use App\Organization;
use Faker\Generator as Faker;

$factory->define(Organization::class, function (Faker $faker) {
    return [
        'org_name'=>'Powervision',
        'email'=>'info@sosense.co.in',
        'mobile_no'=>'123-123-1234',
        'address_line1'=>'pan card club road,Baner',
        // 'country_id'=>101,
        // 'state_id'=>'Baner',
        // 'city_id'=>'Baner',
        'zipcode'=>'411045'
    ];
});
