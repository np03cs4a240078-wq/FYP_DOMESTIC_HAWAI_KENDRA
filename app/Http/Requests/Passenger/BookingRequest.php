<?php

namespace App\Http\Requests\Passenger;

use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'flight_id' => [$this->isMethod('post') ? 'required' : 'prohibited', 'integer', 'exists:flights,id'],
            'travel_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'passengers' => ['sometimes', 'required', 'integer', 'min:1', 'max:'.config('flights.max_pax')],
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{7,20}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'travel_date.after_or_equal' => 'The travel date cannot be in the past.',
            'contact_phone.regex' => 'Enter a valid phone number, for example 98XXXXXXXX.',
        ];
    }
}