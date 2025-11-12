<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LeadsStoreRequest extends FormRequest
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
            'lead_status'=> 'required',
            'salutation'=> 'required',
            'fname'=> 'required',
            'mname'=> 'nullable',
            'lname'=> 'nullable',
            'suffix'=> 'nullable',
            'company_name'=> 'nullable',
            'title'=> 'nullable',
            'phone'=>'nullable|numeric',
            'department'=>'nullable',
            'email'=>'nullable|email',
            'website'=>'nullable|url',
            'mobile'=>'nullable|numeric|regex:/^[789]\d{9}$/',
            'source'=>'nullable',
            'industry'=>'nullable',
            'employees'=>'nullable|numeric',
            'rating'=>'nullable',
            'desc'=>'nullable',
            'lead_addr'=>'nullable',
            'lead_city'=>'nullable|regex:/^[a-zA-Z]+$/u',
            'lead_state'=>'nullable|regex:/^[a-zA-Z]+$/u',
            'lead_country'=>'nullable|regex:/^[a-zA-Z]+$/u',
            'lead_zip'=>'nullable|numeric',
        ];
    }
}
