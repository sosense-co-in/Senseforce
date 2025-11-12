<?php

namespace App;

use App\Traits\ByRoleScope;
use Illuminate\Database\Eloquent\Model;

class QuotationEmail extends Model
{
    use ByRoleScope;
    protected $table = 'quotation_emails';

    public $fillable = ['to','cc','bcc','subject','message','quotation_no','cust_id','quotation_id','revised_quotation_id','created_by'];

    public function quotation()
    {
        return $this->belongsTo(Quotation::class, 'quotation_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'cust_id');
    }
    public function sentBy()
    {
        return $this->belongsTo('App\User', 'created_by');
    }

    public function account()
    {
        return $this->belongsTo('App\Account', 'cust_id');
    }
}
