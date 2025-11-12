<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class QuotationRevised extends Model
{
    protected $table = 'quotation_revised';
    protected $fillable = ['subject','quotation_no','quotation_id','account_id','opportunity_id','contact_id','note','date','validity','fk_cust_id','template_id','expiry_date','status','remark','created_by','updated_by'];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'fk_cust_id');
    }

    public function items()
    {
        return $this->hasMany(RevisedQtnItem::class, 'quotation_id');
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
        return $this->hasMany(RevisedQtnTCS::class, 'quotation_id');
    }

    public function user()
    {
        return $this->belongsTo('App\User', 'created_by');
    }
    public function template()
    {
        return $this->belongsTo('App\QuotationTemplate', 'template_id');
    }
}
