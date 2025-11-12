<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class QuotationItem extends Model
{
    protected $table = 'quotation_items';

    protected $fillable = ['quotation_id','item_desc','cost_per_unit','qty','total_cost','created_by','updated_by', 'gst_rate','gst_amount',    'total_with_gst'];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }


}
