<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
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
            'from' => 'required|after:yesterday',
            'to' => 'required|after:form',
            'destination' => 'required',
            'adults_number' => 'required|gt:0',
            'children' => 'required',
        ];
    }


    /**
     * @return array|string[]
     */
    public function messages(): array
    {
        return [
            'from.after' => 'Please pick up a future date.',
            'to.after' => 'Please pick up a future date.',
            'adults_number.gt' => 'Adults number must be greater than zero.',
        ];
    }
}
