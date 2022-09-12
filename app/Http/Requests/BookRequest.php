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
            // 'date' => 'required|after:yasterday',
            // 'departure' => 'required|after:date',
            // 'destination' => 'required',
            // 'adults_number' => 'required',
        ];
    }


    /**
     * @return array|string[]
     */
    public function messages(): array
    {
        return [
            'date.after' => 'Please pick up a future date.',
            'departure.after' => 'Please pick up a future date.',
        ];
    }
}
