<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactStoreRequest extends FormRequest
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
            'salutation'=>'required',
            'first_name'=>'required',
            'last_name'=>'nullable',
            'account_id'=>'required',
            'title'=>'required',
            'email_id'=>'nullable|email',
            'mobile'=>'nullable|numeric',
            'fax_no'=>'nullable|numeric',
            'phone'=>'nullable|numeric',
            'mail_city'=>'nullable|regex:/^[a-zA-Z]+$/u',
            'mail_state'=>'nullable|regex:/^[a-zA-Z]+$/u',
            'mail_country'=>'nullable|regex:/^[a-zA-Z]+$/u',
            'mail_zip'=>'nullable|numeric',

        ];
    }
}
