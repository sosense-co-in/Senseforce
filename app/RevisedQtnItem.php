<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RevisedQtnItem extends Model
{
    protected $table = 'revised_qtn_items';

    protected $fillable = ['quotation_id','quotation_type','item_desc','cost_per_unit','qty','total_cost','created_by','updated_by'];
}
