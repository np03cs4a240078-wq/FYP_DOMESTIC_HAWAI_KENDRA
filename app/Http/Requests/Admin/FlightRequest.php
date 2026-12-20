<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FlightRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'flight_number' => strtoupper(trim((string) $this->input('flight_number'))),
            'origin' => strtoupper((string) $this->input('origin')),
            'destination' => strtoupper((string) $this->input('destination')),
        ]);
    }

    public function rules(): array
    {
        $cities = array_keys(config('flights.cities'));
        $flight = $this->route('flight');

        return [
            'airline' => ['required', 'string', 'max:100'],
            'flight_number' => [
                'required', 'string', 'max:20',
                Rule::unique('flights', 'flight_number')->ignore($flight?->id),
            ],
            'origin' => ['required', Rule::in($cities)],
            'destination' => ['required', Rule::in($cities), 'different:origin'],
            'departure_time' => ['required', 'date_format:H:i'],
            'arrival_time' => ['required', 'date_format:H:i', 'after:departure_time'],
            'distance_km' => ['required', 'integer', 'min:1', 'max:2000'],
            'base_fare_npr' => ['required', 'integer', 'min:0', 'max:100000'],
            'seats_available' => ['required', 'integer', 'min:0', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'base_fare_npr' => 'fare',
            'seats_available' => 'seats',
            'distance_km' => 'distance',
        ];
    }

    public function messages(): array
    {
        return [
            'destination.different' => 'The destination must be different from the origin.',
            'arrival_time.after' => 'The arrival time must be after the departure time.',
        ];
    }
}
