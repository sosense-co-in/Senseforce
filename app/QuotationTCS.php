<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class QuotationTCS extends Model
{
    protected $table = 'quotations_tc';
    protected $fillable = ['quotation_id','tc_name','tc_desc','tc_id'];
}
