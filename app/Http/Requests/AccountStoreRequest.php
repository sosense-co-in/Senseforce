<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AccountStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name'=> 'required',
            'phone'=>'nullable|numeric',
            'fax_no'=>'nullable|numeric',
            'email'=>'nullable|email',
            'fax_no'=>'nullable|numeric',
            'employees'=>'nullable|numeric',
            'sales_turnover'=>'nullable|numeric',
            'website'=>'nullable',
            'industry'=>'nullable|regex:/^[a-zA-Z]+$/u',
            'ship_city'=>'nullable|regex:/^[a-zA-Z]+$/u',
            'ship_state'=>'nullable|regex:/^[a-zA-Z]+$/u',
            'ship_country'=>'nullable|regex:/^[a-zA-Z]+$/u',
            'bill_city'=>'nullable|regex:/^[a-zA-Z]+$/u',
            'bill_state'=>'nullable|regex:/^[a-zA-Z]+$/u',
            'bill_country'=>'nullable|regex:/^[a-zA-Z]+$/u',
            'bill_zip'=>'nullable|numeric',
            'ship_zip'=>'nullable|numeric',
        ];
    }
}
