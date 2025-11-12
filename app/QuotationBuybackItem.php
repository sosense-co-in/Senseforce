<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuotationBuybackItem extends Model
{


    protected $fillable = [
        'quotation_id',
        'item_desc',
        'cost_per_unit',
        'qty',
        'total_cost'
    ];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }
}
