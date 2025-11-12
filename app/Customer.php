<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $table="customers";

    protected $fillable =['company_name','status_id','contact_PersonName','mobile_no','email_id','address_line1','address_line2'];

    public function calls()
    {
        return $this->hasMany('App\Call', 'fk_cust_id');
    }
    public function quotations()
    {
        return $this->hasMany('App\Quotation', 'fk_cust_id');
    }

    public function status()
    {
        return $this->belongsTo(CallStatus::class, 'status_id');
    }

    public function emails()
    {
        return $this->hasMany(QuotationEmail::class, 'cust_id');
    }
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'fk_cust_id');
    }

}
