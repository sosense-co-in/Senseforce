<?php
namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuybackItem extends Model
{
    // use HasFactory;

    protected $table = 'buyback_items';

    protected $fillable = [
        'quotation_id',
        'item_desc',
        'cost_per_unit',
        'qty',
        'total_cost',
        'gst_rate',
        'gst_amount',
        'total_with_gst',
    ];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class);
    }
}
