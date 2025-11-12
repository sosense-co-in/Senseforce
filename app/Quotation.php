<?php

namespace App;

use App\Traits\ByRoleScope;
use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    use ByRoleScope;
    protected $table = 'quotations';


    protected $fillable = ['subject','quotation_no','note','date','validity','expiry_date','status','fk_cust_id','template_id','account_id','opportunity_id','contact_id','remark','created_by','updated_by',];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'fk_cust_id');
    }

    public function items()
    {
        return $this->hasMany(QuotationItem::class, 'quotation_id');
    }
    public function revision()
    {
        return $this->hasMany(QuotationRevised::class, 'quotation_id');
    }

    public function account()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }
    public function contact()
    {
        return $this->belongsTo(Contact::class, 'contact_id');
    }
    public function oppt()
    {
        return $this->belongsTo(Opportunities::class, 'opportunity_id');
    }

    public function tc()
    {
        return $this->hasMany(QuotationTCS::class,'quotation_id');
    }

    public function user()
    {
        return $this->belongsTo('App\User', 'created_by');
    }
    public function template()
    {
        return $this->belongsTo('App\QuotationTemplate', 'template_id');
    }

    public function buyback_items()
    {
        return $this->hasMany(BuybackItem::class);
    }
}
