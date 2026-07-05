<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'event_id' => 'required|exists:events,id',
            'seats_booked' => 'required|integer|min:1|max:4',
        ];
    }

    public function messages()
    {
        return [
            'seats_booked.max' => 'You cannot book more than 4 seats in a single booking.',
        ];
    }
}
