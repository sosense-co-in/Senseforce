<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class QuotationTC extends Model
{
    protected $table="quotation_t_c_s";
    protected $fillable =['name','description','created_by','updated_by'];


}
