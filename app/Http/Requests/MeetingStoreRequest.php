<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MeetingStoreRequest extends FormRequest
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
            'subject'=> 'required',
            'status'=> 'required',
            'contact' => 'required',
            'related_to'=> 'nullable',
            'location' => 'nullable',
            'start_date' => 'nullable',
            'start_time' => 'nullable',
            'end_date' => 'nullable',
            'end_time' => 'nullable',
            'description'=> 'nullable',
            'rem_date'=> 'nullable',
            'rem_time'=> 'nullable',
        ];
    }
}
