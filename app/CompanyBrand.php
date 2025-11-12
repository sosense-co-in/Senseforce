<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CompanyBrand extends Model
{
    protected $table="company_brands";
    protected $fillable =['name'];
}
