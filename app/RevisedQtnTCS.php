<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RevisedQtnTCS extends Model
{
    protected $table = 'revised_qtn_tc';
    protected $fillable = ['quotation_id','tc_name','tc_desc','tc_id'];
}
