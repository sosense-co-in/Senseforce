<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OpportunitiesStoreRequest extends FormRequest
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
                'account_id'=> 'required',
                'stage'=> 'required',
                'amount'=> 'required|numeric',
                'mobile_no'=> 'nullable|numeric|regex:/^[789]\d{9}$/',
                'probability'=> 'nullable|numeric',
                'type'=> 'nullable',
                'closed_date'=> 'nullable',
                'loss_reason'=>'nullable',
                'next_step'=>'nullable',
                'source'=>'nullable',
                'description'=>'nullable',

        ];
    }
}
