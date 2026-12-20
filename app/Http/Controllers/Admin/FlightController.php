<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FlightRequest;
use App\Models\Flight;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Manage flights, schedules, fares and seat availability.
 */
class FlightController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $origin = strtoupper((string) $request->query('origin', ''));
        $destination = strtoupper((string) $request->query('destination', ''));

        $flights = Flight::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('flight_number', 'like', "%{$search}%")
                        ->orWhere('airline', 'like', "%{$search}%");
                });
            })
            ->when($origin !== '', fn ($query) => $query->where('origin', $origin))
            ->when($destination !== '', fn ($query) => $query->where('destination', $destination))
            ->orderBy('origin')
            ->orderBy('destination')
            ->orderBy('departure_time')
            ->paginate(15)
            ->withQueryString();

        return view('admin.flights.index', [
            'flights' => $flights,
            'cities' => config('flights.cities'),
            'filters' => compact('search', 'origin', 'destination'),
        ]);
    }

    public function create(): View
    {
        return view('admin.flights.create', $this->formData(new Flight([
            'origin' => config('flights.hub'),
            'seats_available' => 18,
        ])));
    }

    public function store(FlightRequest $request): RedirectResponse
    {
        $flight = Flight::create($request->validated());

        return redirect()->route('admin.flights.index')
            ->with('status', "Flight {$flight->flight_number} added.");
    }

    public function edit(Flight $flight): View
    {
        return view('admin.flights.edit', $this->formData($flight));
    }

    public function update(FlightRequest $request, Flight $flight): RedirectResponse
    {
        $flight->update($request->validated());

        return redirect()->route('admin.flights.index')
            ->with('status', "Flight {$flight->flight_number} updated.");
    }

    public function destroy(Flight $flight): RedirectResponse
    {
        $flight->delete();

        return redirect()->route('admin.flights.index')
            ->with('status', "Flight {$flight->flight_number} deleted.");
    }

    private function formData(Flight $flight): array
    {
        return [
            'flight' => $flight,
            'cities' => config('flights.cities'),
            'airlines' => Flight::query()->distinct()->orderBy('airline')->pluck('airline'),
        ];
    }
}
