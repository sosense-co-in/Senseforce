<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PriceList extends Model
{
    public function category()
    {
        return $this->belongsTo('App\ProductCategory', 'category_id');
    }
    public function type()
    {
        return $this->belongsTo('App\ProductType', 'product_type_id');
    }
    public function brand()
    {
        return $this->belongsTo('App\CompanyBrand', 'brand_name_id');
    }
    public function voltage()
    {
        return $this->belongsTo('App\VoltageCategory', 'voltage_id');
    }
}
