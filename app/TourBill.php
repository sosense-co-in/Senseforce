<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class TourBill extends Model
{
    protected $fillable = [
        'created_by',
        'date',
        'include_people',
        'people_names',
        'tour_state',
        'tour_city',
        'tour_location',
        'tour_from_date',
        'tour_to_date',
        'purpose',
        'other_purpose',
        'company',
        'expense_details',
        'subtotal_ticket',
        'subtotal_conveyance',
        'subtotal_food',
        'subtotal_misc',
        'subtotal_total',
        'advance',
        'advance_date',
        'balance',
        'signature',
        'approved_by',
        'approved_by_user_id',
        'status',
        'remarks',
        'verification_status',
        'verified_at',
        'verified_by',
    ];

    protected $casts = [
        'people_names' => 'array',
        'expense_details' => 'array',
        'rows' => 'array',
        'tour_from_date' => 'date',
        'tour_to_date' => 'date',
        'date' => 'date',
        'advance_date' => 'date',
        'verified_at' => 'datetime',
        'include_people' => 'boolean',
        'subtotal_ticket' => 'decimal:2',
        'subtotal_conveyance' => 'decimal:2',
        'subtotal_food' => 'decimal:2',
        'subtotal_misc' => 'decimal:2',
        'subtotal_total' => 'decimal:2',
        'advance' => 'decimal:2',
        'balance' => 'decimal:2'
    ];

    protected $attributes = [
        'expense_details' => '[]'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getExpenseDetailsAttribute($value)
    {
        if (is_array($value)) {
            return $value;
        }
        return json_decode($value, true) ?: [];
    }



    public function getPeopleNamesAttribute($value)
    {
        return json_decode($value, true);
    }

    public function setPeopleNamesAttribute($value)
    {
        $this->attributes['people_names'] = json_encode($value);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeCreatedBy($query, $userId)
    {
        return $query->where('created_by', $userId);
    }
    public function setExpenseDetailsAttribute($value)
    {
        $this->attributes['expense_details'] = is_array($value) ? json_encode($value) : $value;
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class); // Adjust class if different
    }
    // In TourBill model
    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
