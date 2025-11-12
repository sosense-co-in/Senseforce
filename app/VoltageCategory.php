<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VoltageCategory extends Model
{
    protected $table="voltage_categories";
    protected $fillable =['name'];
}
