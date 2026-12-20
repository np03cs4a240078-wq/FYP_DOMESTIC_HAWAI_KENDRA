@php
    $input = 'w-full border border-slate-300 rounded-xl px-3 py-2 text-sm bg-white outline-none focus:ring-2 focus:ring-red-500';
    $label = 'block text-xs font-semibold text-slate-600 mb-1';
@endphp

<div class="bg-white border border-slate-200 rounded-2xl p-6 shadow-sm space-y-6 max-w-3xl">
    <div>
        <h2 class="font-bold text-slate-900 mb-3"><i class="fa-solid fa-plane text-red-600 mr-1"></i> Flight</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="airline" class="{{ $label }}">Airline</label>
                <input id="airline" name="airline" list="airline-list" value="{{ old('airline', $flight->airline) }}" required class="{{ $input }}" />
                <datalist id="airline-list">
                    @foreach ($airlines as $airline)
                        <option value="{{ $airline }}"></option>
                    @endforeach
                </datalist>
            </div>
            <div>
                <label for="flight_number" class="{{ $label }}">Flight number</label>
                <input id="flight_number" name="flight_number" value="{{ old('flight_number', $flight->flight_number) }}" placeholder="U4-321" required class="{{ $input }} font-mono uppercase" />
            </div>
        </div>
    </div>

    <div>
        <h2 class="font-bold text-slate-900 mb-3"><i class="fa-solid fa-route text-red-600 mr-1"></i> Route and schedule</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach (['origin' => 'From', 'destination' => 'To'] as $field => $text)
                <div>
                    <label for="{{ $field }}" class="{{ $label }}">{{ $text }}</label>
                    <select id="{{ $field }}" name="{{ $field }}" required class="{{ $input }}">
                        <option value="" disabled @selected(! old($field, $flight->$field))>Choose a city</option>
                        @foreach ($cities as $code => $name)
                            <option value="{{ $code }}" @selected(old($field, $flight->$field) === $code)>{{ $name }} ({{ $code }})</option>
                        @endforeach
                    </select>
                </div>
            @endforeach
            <div>
                <label for="departure_time" class="{{ $label }}">Departure time</label>
                <input id="departure_time" name="departure_time" type="time" value="{{ old('departure_time', $flight->departure_time) }}" required class="{{ $input }}" />
            </div>
            <div>
                <label for="arrival_time" class="{{ $label }}">Arrival time</label>
                <input id="arrival_time" name="arrival_time" type="time" value="{{ old('arrival_time', $flight->arrival_time) }}" required class="{{ $input }}" />
            </div>
            <div>
                <label for="distance_km" class="{{ $label }}">Distance (km)</label>
                <input id="distance_km" name="distance_km" type="number" min="1" max="2000" value="{{ old('distance_km', $flight->distance_km) }}" required class="{{ $input }}" />
            </div>
        </div>
    </div>

    <div>
        <h2 class="font-bold text-slate-900 mb-3"><i class="fa-solid fa-tags text-red-600 mr-1"></i> Fare and seats</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="base_fare_npr" class="{{ $label }}">Fare per passenger (NPR)</label>
                <input id="base_fare_npr" name="base_fare_npr" type="number" min="0" max="100000" step="50" value="{{ old('base_fare_npr', $flight->base_fare_npr) }}" required class="{{ $input }}" />
            </div>
            <div>
                <label for="seats_available" class="{{ $label }}">Seats available</label>
                <input id="seats_available" name="seats_available" type="number" min="0" max="500" value="{{ old('seats_available', $flight->seats_available) }}" required class="{{ $input }}" />
            </div>
        </div>
    </div>

    <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-bold px-5 py-2.5 rounded-xl text-sm transition">
            <i class="fa-solid fa-floppy-disk mr-1"></i> {{ $submit }}
        </button>
        <a href="{{ route('admin.flights.index') }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold bg-slate-100 text-slate-700 hover:bg-slate-200 transition">Cancel</a>
    </div>
</div>
