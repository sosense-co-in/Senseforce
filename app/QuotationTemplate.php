<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class QuotationTemplate extends Model
{
    public $table = 'quotation_templates';
    protected $fillable = ['title','company_name','subtitle','logo','full_address'];
    public function employees()
    {
        return $this->belongsToMany('App\Employee', 'emp_temps','temp_id', 'emp_id' );
    }
}
